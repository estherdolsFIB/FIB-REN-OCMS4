<?php namespace Rw\Impulsabalears\Components;

use Alxy\Captcha\Models\Settings;
use Cms;
use Auth;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Event;
use Validator;
use RainLab\User\Models\User;
use RainLab\User\Models\Setting as UserSettings;
use RainLab\User\Models\UserLog;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Log;
use NotFoundException;
use October\Rain\Exception\ApplicationException;
use October\Rain\Support\Facades\Flash;
use October\Rain\Support\Facades\Mail;
use ReCaptcha\ReCaptcha;
use Request;

/**
 * Registration displays registration forms
 *
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
class Registration extends \RainLab\User\Components\Registration
{
    /**
     * onRegister
     */
    public function onRegister()
    {
        try {
            if (!$this->canRegister()) {
                throw new NotFoundException;
            }

            $data = post();

            $user = $this->createNewUser($data);

            if ($event = $this->fireSystemEvent('rainlab.user.register', [$user])) {
                return $event;
            }

            $profile = \Rw\Impulsabalears\Models\Profile::getFromUser($user);

            if (!empty($data['company'])) {
                $profile->update([
                    'company' => $data['company'],
                ]);
            }
            if (!empty($data['position'])) {
                $profile->update([
                    'position' => $data['position'],
                ]);
            }
            if (!empty($data['phone'])) {
                $profile->update([
                    'phone' => $data['phone'],
                ]);
            }
            if (!empty($data['is_newsletter'])) {
                $profile->update([
                    'is_newsletter' => true,
                ]);
            }
            if (!empty($data['is_accepted'])) {
                $profile->update([
                    'is_accepted' => true,
                ]);
            }
            if (!empty($data['is_position'])) {
                $profile->update([
                    'is_position' => true,
                ]);
            }
            if (!empty($data['is_specialisation'])) {
                $profile->update([
                    'is_specialisation' => true,
                ]);
            }
            if (!empty($data['is_dynamics'])) {
                $profile->update([
                    'is_dynamics' => true,
                ]);
            }
            if (!empty($data['is_exporter'])) {
                $profile->update([
                    'is_exporter' => true,
                ]);
            }
            if (!empty($data['is_activation'])) {
                $profile->update([
                    'is_activation' => true,
                ]);
            }
            if (!empty($data['is_events'])) {
                $profile->update([
                    'is_events' => true,
                ]);
            }
            $profile->update([
                'language' => $data['language'],
            ]);

            $tags = [];
            if (!empty($data['is_position'])) {
                array_push($tags, 'Posicionamiento competitivo y factores críticos');
            }
            if (!empty($data['is_specialisation'])) {
                array_push($tags, 'Especialización productiva y clusterización');
            }
            if (!empty($data['is_dynamics'])) {
                array_push($tags, 'Dinámica empresarial');
            }
            if (!empty($data['is_exporter'])) {
                array_push($tags, 'Capacidad exportadora');
            }
            if (!empty($data['is_activation'])) {
                array_push($tags, 'Activación de palancas estratégicas');
            }
            if (!empty($data['is_events'])) {
                array_push($tags, 'Invitaciones e información sobre nuestros eventos');
            }

            if ($tags != []) {
                try {
                    $mailchimp = new \MailchimpMarketing\ApiClient();

                    $mailchimp->setConfig([
                        'apiKey' => env('MAILCHIMP_API_KEY'),
                        'server' => env('MAILCHIMP_SERVER_PREFIX')
                    ]);

                    $listId = env('MAILCHIMP_LIST_ID');

                    $mailchimp->lists->addListMember($listId, [
                        "email_address" => $data['email'],
                        "status" => "unsubscribed",
                        "language" => $data['language'] === 'ca' ? 'ca' : 'es_ES',
                        "merge_fields" => [
                            "FNAME" => $data['first_name'],
                            "LNAME" => $data['last_name']
                        ],
                        "tags" => $tags
                    ]);
                } catch (Exception $e) {
                    Flash::error(Lang::get('rw.impulsabalears::lang.errors.newsletter'));
                    Log::error($e->getMessage());
                }
            }

            Flash::success(Lang::get('rw.impulsabalears::lang.success.register'));

            Auth::login($user);

            if ($redirect = Cms::redirectIntendedFromPost()) {
                return $redirect;
            }
        } catch (Exception $ex) {
            if (Request::ajax()) {
                throw $ex;
            } else {
                Flash::error($ex->getMessage());
            }
        }
    }

    protected function createNewUser(array $input): User
    {
        if (!array_key_exists('password_confirmation', $input)) {
            $input['password_confirmation'] = $input['password'] ?? '';
        }

        if ($input['email_confirmation'] != $input['email']) {
            throw new ApplicationException(Lang::get('rw.impulsabalears::lang.errors.email_confirmation'));
        }

        if ($input['password_confirmation'] != $input['password']) {
            throw new ApplicationException(Lang::get('rw.impulsabalears::lang.errors.passwd_confirmation'));
        }

        $data['language'] = \RainLab\Translate\Classes\Translator::instance()->getLocale();

        $rules = [
            'first_name' => 'required',
            'last_name' => 'required',
            'company' => 'required',
            'position' => 'required',
            'email' => 'required|email',
            'email_confirmation' => 'required|email',
            'password' => 'required|min:8',
            'password_confirmation' => 'required|min:8',
            'legal' => 'required'
        ];

        $customMessages = [
            'first_name.required' => Lang::get('rw.impulsabalears::lang.errors.name'),
            'last_name.required' => Lang::get('rw.impulsabalears::lang.errors.surname'),
            'company.required' => Lang::get('rw.impulsabalears::lang.errors.company'),
            'position.required' => Lang::get('rw.impulsabalears::lang.errors.position'),
            'email.required' => Lang::get('rw.impulsabalears::lang.errors.email'),
            'email_confirmation.required' => Lang::get('rw.impulsabalears::lang.errors.email_confirm'),
            'password.required' => Lang::get('rw.impulsabalears::lang.errors.password'),
            'password_confirmation.required' => Lang::get('rw.impulsabalears::lang.errors.password_confirm'),
            'legal.required' => Lang::get('rw.impulsabalears::lang.errors.legal')
        ];

        if ($this->loginAttribute() !== UserSettings::LOGIN_USERNAME) {
            unset($rules['username']);
        }

        Validator::make(
            $input,
            $rules,
            $customMessages
        )
            ->validate();

        if (!env('APP_DEBUG')) {
            if (isset($data['g-recaptcha-response'])) {
                $recaptcha = new ReCaptcha(Settings::get('secret_key'));

                $response = $recaptcha->verify(
                    $data['g-recaptcha-response'],
                    Request::ip()
                );

                if (!$response->isSuccess()) {
                    throw new ApplicationException(Lang::get('rw.impulsabalears::lang.errors.captcha'));
                }
            }
        }
        if ($ipAddress = Request::ip()) {
            $data['created_ip_address'] = $data['last_ip_address'] = $ipAddress;
        }

        Event::fire('rainlab.user.beforeRegister', [&$data]);

        $userActivation = UserSettings::get('activate_mode') == UserSettings::ACTIVATE_USER;

        $user = User::create([
            'first_name' => $input['first_name'],
            'last_name' => $input['last_name'],
            'email' => $input['email'],
            'password' => $input['password'],
            'password_confirmation' => $input['password_confirmation'],
            'activated_at' => $userActivation ? Carbon::now()->toDateTimeString() : null
        ]);
        $user->groups()->attach(2);

        UserLog::createRecord($user->getKey(), UserLog::TYPE_NEW_USER, [
            'user_full_name' => $user->full_name,
        ]);

        return $user;
    }

    public function canRegister(): bool
    {
        return UserSettings::get('allow_registration');
    }

        /**
     * Sends the activation email to a user
     * @param  User $user
     * @return void
     */
    protected function sendActivationEmail($user)
    {
        $code = implode('!', [$user->id, $user->getActivationCode()]);

        $link = $this->makeActivationUrl($code);

        $data = [
            'name' => $user->first_name,
            'surname' => $user->last_name,
            'link' => $link,
            'code' => $code
        ];

        Mail::send('rw.impulsabalears::mail.activate', $data, function($message) use ($user) {
            $message->to($user->email, $user->name);
        });
    }

        /**
     * Returns a link used to activate the user account.
     * @return string
     */
    protected function makeActivationUrl($code)
    {
        $params = [
            $this->property('paramCode') => $code
        ];

        if ($pageName = $this->property('activationPage')) {
            $url = $this->pageUrl($pageName, $params);
        }
        else {
            $url = $this->currentPageUrl($params);
        }

        if (strpos($url, $code) === false) {
            $url .= '?activate=' . $code;
        }

        return $url;
    }
}
