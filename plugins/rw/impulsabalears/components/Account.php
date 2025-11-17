<?php

namespace Rw\Impulsabalears\Components;

use ApplicationException;
use Event;
use Exception;
use Flash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Lang;
use Auth;
use RainLab\User\Models\Setting as UserSettings;
use RainLab\User\Models\User;
use Request;
use Rw\Impulsabalears\Models\Profile;
use ValidationException;
use Validator;


/**
 * Account Component
 *
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
class Account extends \RainLab\User\Components\Account
{
    public function componentDetails()
    {
        return [
            'name' => 'Account Component extension',
            'description' => 'This components extends RainLab\User\Components\Account'
        ];
    }

    public function defineProperties()
    {
        return [
            'redirect' => [
                'title'       => /*Redirect to*/ 'rainlab.user::lang.account.redirect_to',
                'description' => /*Page name to redirect to after update, sign in or registration.*/ 'rainlab.user::lang.account.redirect_to_desc',
                'type'        => 'dropdown',
                'default'     => ''
            ],
            'paramCode' => [
                'title'       => /*Activation Code Param*/ 'rainlab.user::lang.account.code_param',
                'description' => /*The page URL parameter used for the registration activation code*/ 'rainlab.user::lang.account.code_param_desc',
                'type'        => 'string',
                'default'     => 'code'
            ],
            'forceSecure' => [
                'title'       => /*Force secure protocol*/ 'rainlab.user::lang.account.force_secure',
                'description' => /*Always redirect the URL with the HTTPS schema.*/ 'rainlab.user::lang.account.force_secure_desc',
                'type'        => 'checkbox',
                'default'     => 0
            ],
            'requirePassword' => [
                'title'       => /*Confirm password on update*/ 'rainlab.user::lang.account.update_requires_password',
                'description' => /*Require the current password of the user when changing their profile.*/ 'rainlab.user::lang.account.update_requires_password_comment',
                'type'        => 'checkbox',
                'default'     => 0
            ],
        ];
    }

    public function onSendUpdatePassword()
    {
        $data = post();

        $user = User::where('email', $data['email'])->firstOrFail();

        if ($user) {
            $vars = [
                'name' => $user->first_name,
                'surnames' => $user->last_name,
                'email' => $user->email,
            ];

            Mail::send(
                'rw.impulsabalears::mail.reset_passwd',
                $vars,
                function ($message) use ($user) {
                    $message->to(env('MAIL_TO', $user->email));
                    $message->from(env('MAIL_FROM_ADDRESS', 'com@impulsabalears.org'));
                    $message->subject('Restablecer la constraseña - IMPULSA BALEARS');
                }
            );
        } else {
            throw new ApplicationException(Lang::get('rw.impulsabalears::lang.errors.email_no_registered'));
        }
    }

    public function onUpdatePassword()
    {
        $data = post();

        $user = User::where('email', $data['email'])->firstOrFail();

        if ($user) {
            $vars = [
                'name' => $user->first_name,
                'surnames' => $user->last_name,
                'email' => $user->email,
            ];

            Mail::send(
                'rw.impulsabalears::mail.reset_passwd',
                $vars,
                function ($message) use ($user) {
                    $message->to(env('MAIL_TO', $user->email));
                    $message->from(env('MAIL_FROM_ADDRESS', 'com@impulsabalears.org'));
                    $message->subject('Restablecer la constraseña - IMPULSA BALEARS');
                }
            );
        } else {
            throw new ApplicationException(Lang::get('rw.impulsabalears::lang.errors.email_no_registered'));
        }
    }

    /**
     * Update the user with Profile data
     */
    public function onUpdate()
    {
        if (!$user = $this->user()) {
            return;
        }

        $data = post();
        $profile = Profile::getFromUser($user);

        $rules = [];
        $customMessages = [];

        foreach (array_keys($data) as $key) {
            $rules[$key] = 'required';

            $customMessages[$key . '.required'] = Lang::get('rw.impulsabalears::lang.errors.' . $key);

            unset($rules['username']);
        }

        if (isset($data->password)) {
            $rules['password'] = 'required|min:8';
        }

        $validation = Validator::make(
            $data,
            $rules,
            $customMessages
        );

        if ($validation->fails()) {
            throw new ValidationException($validation);
        }

        $data['is_position'] ?? $data['is_position'] = 0;
        $data['is_specialisation'] ?? $data['is_specialisation'] = 0;
        $data['is_dynamics'] ?? $data['is_dynamics'] = 0;
        $data['is_exporter'] ?? $data['is_exporter'] = 0;
        $data['is_activation'] ?? $data['is_activation'] = 0;
        $data['is_events'] ?? $data['is_events'] = 0;

        if (array_key_exists('password', $data) && strlen($data['password'])) {
            $data['password_confirmation'] = $data['password'];
        }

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

        if (!$user->profile->is_newsletter && !$user->profile->is_position && !$user->profile->is_specialisation && !$user->profile->is_dynamics && !$user->profile->is_exporter && !$user->profile->is_activation && !$user->profile->is_events && $tags != []) {
            try {
                $mailchimp = new \MailchimpMarketing\ApiClient();

                $mailchimp->setConfig([
                    'apiKey' => env('MAILCHIMP_API_KEY'),
                    'server' => env('MAILCHIMP_SERVER_PREFIX')
                ]);

                $listId = env('MAILCHIMP_LIST_ID');

                $mailchimp->lists->addListMember($listId, [
                    "email_address" => $data['email'] ?? $user->email,
                    "status" => "subscribed",
                    "merge_fields" => [
                        "FNAME" => $data['first_name'] ?? $user->first_name,
                        "LNAME" => $data['list_name'] ?? $user->list_name
                    ],
                    "tags" => $tags
                ]);
            } catch (Exception $e) {
                Flash::error(Lang::get('rw.impulsabalears::lang.errors.newsletter'));
                Log::error($e->getMessage());
            }
        } else if ($tags == [] && ($user->profile->is_newsletter || $user->profile->is_position || $user->profile->is_specialisation || $user->profile->is_dynamics || $user->profile->is_exporter || $user->profile->is_activation || $user->profile->is_events)) {

            $mailchimp = new \MailchimpMarketing\ApiClient();

            $mailchimp->setConfig([
                'apiKey' => env('MAILCHIMP_API_KEY'),
                'server' => env('MAILCHIMP_SERVER_PREFIX')
            ]);

            $listId = env('MAILCHIMP_LIST_ID');
            $subscriberHash = md5(strtolower($user->email));

            // actualizar las tags
            $tags = [
                [
                    "name" => "Posicionamiento competitivo y factores críticos",
                    "status" => "inactive"
                ],
                [
                    "name" => "Especialización productiva y clusterización",
                    "status" => "inactive"
                ],
                [
                    "name" => "Dinámica empresarial",
                    "status" => "inactive"
                ],
                [
                    "name" => "Capacidad exportadora",
                    "status" => "inactive"
                ],
                [
                    "name" => "Activación de palancas estratégicas",
                    "status" => "inactive"
                ],
                [
                    "name" => "Invitaciones e información sobre nuestros eventos",
                    "status" => "inactive"
                ],
            ];

            $mailchimp->lists->updateListMemberTags($listId, $subscriberHash, [
                "tags" => $tags,
            ]);
        }

        $profile->update($data);
        $user->fill($data);
        $user->save();

        if ($tags != []) {
            try {
                $mailchimp = new \MailchimpMarketing\ApiClient();

                $mailchimp->setConfig([
                    'apiKey' => env('MAILCHIMP_API_KEY'),
                    'server' => env('MAILCHIMP_SERVER_PREFIX')
                ]);

                $listId = env('MAILCHIMP_LIST_ID');
                $subscriberHash = md5(strtolower($user->email));

                $mailchimp->lists->updateListMember($listId, $subscriberHash, [
                    "email_address" => $user->email,
                    "status" => "subscribed",
                    "merge_fields" => [
                        "FNAME" => $user->first_name,
                        "LNAME" => $user->last_name
                    ],
                    "tags" => $tags
                ]);

                $tags = [
                    [
                        "name" => "Posicionamiento competitivo y factores críticos",
                        "status" => empty($data['is_position']) ? "inactive" : "active"
                    ],
                    [
                        "name" => "Especialización productiva y clusterización",
                        "status" => empty($data['is_specialisation']) ? "inactive" : "active"
                    ],
                    [
                        "name" => "Dinámica empresarial",
                        "status" => empty($data['is_dynamics']) ? "inactive" : "active"
                    ],
                    [
                        "name" => "Capacidad exportadora",
                        "status" => empty($data['is_exporter']) ? "inactive" : "active"
                    ],
                    [
                        "name" => "Activación de palancas estratégicas",
                        "status" => empty($data['is_activation']) ? "inactive" : "active"
                    ],
                    [
                        "name" => "Invitaciones e información sobre nuestros eventos",
                        "status" => empty($data['is_events']) ? "inactive" : "active"
                    ],
                ];

                $mailchimp->lists->updateListMemberTags($listId, $subscriberHash, [
                    "tags" => $tags,
                ]);
            } catch (Exception $e) {
                Flash::error(Lang::get('rw.impulsabalears::lang.errors.newsletter_update'));
            }
        }

        if (array_key_exists('password', $data) && strlen($data['password'])) {
            Auth::login($user->reload(), true);
        }

        Flash::success(post('flash', Lang::get('rw.impulsabalears::lang.success.update_data')));
    }

    /**
     * Deactivate user
     */
    public function onDeactivate()
    {

        if (!$user = $this->user()) {
            return;
        }

        if (!$user->checkHashValue('password', post('password'))) {
            throw new ApplicationException(Lang::get('rainlab.user::lang.account.invalid_deactivation_pass'));
        }

        Auth::logout();
        $user->activated_at = null;
        $user->save();

        try {
            $mailchimp = new \MailchimpMarketing\ApiClient();

            $mailchimp->setConfig([
                'apiKey' => env('MAILCHIMP_API_KEY'),
                'server' => env('MAILCHIMP_SERVER_PREFIX')
            ]);

            $listId = env('MAILCHIMP_LIST_ID');
            $subscriberHash = md5(strtolower($user->email));

            $mailchimp->lists->updateListMember($listId, $subscriberHash, [
                "status" => "unsubscribed"
            ]);
        } catch (Exception $e) {
            Log::error($e->getMessage());
        }

        Flash::success(post('flash', Lang::get('rainlab.user::lang.account.success_deactivation')));

        /*
         * Redirect
         */
        if ($redirect = $this->makeRedirection()) {
            return $redirect;
        }
    }

    public function onLogout()
    {
        $user = Auth::getUser();

        Auth::logout();

        if ($user) {
            Event::fire('rainlab.user.logout', [$user]);
        }

        $url = post('redirect', Request::fullUrl());

        Flash::success(Lang::get('rw.impulsabalears::lang.session.logout'));

        return Redirect::to($url);
    }

    /**
     * Activate the user
     * @param  string $code Activation code
     */
    public function onActivate($code = null)
    {
        try {
            $code = post('code', $code);

            $errorFields = ['code' => Lang::get(/*Invalid activation code supplied.*/'rainlab.user::lang.account.invalid_activation_code')];

            /*
             * Break up the code parts
             */
            $parts = explode('!', $code);
            if (count($parts) != 2) {
                throw new ValidationException($errorFields);
            }

            list($userId, $code) = $parts;

            if (!strlen(trim($userId)) || !strlen(trim($code))) {
                throw new ValidationException($errorFields);
            }

            if (!$user = Auth::findUserById($userId)) {
                throw new ValidationException($errorFields);
            }

            if (!$user->attemptActivation($code)) {
                throw new ValidationException($errorFields);
            }

            try {
                $mailchimp = new \MailchimpMarketing\ApiClient();

                $mailchimp->setConfig([
                    'apiKey' => env('MAILCHIMP_API_KEY'),
                    'server' => env('MAILCHIMP_SERVER_PREFIX')
                ]);

                $listId = env('MAILCHIMP_LIST_ID');
                $subscriberHash = md5(strtolower($user->email));

                $mailchimp->lists->updateListMember($listId, $subscriberHash, [
                    "status" => "subscribed"
                ]);
            } catch (Exception $e) {
                Log::error($e->getMessage());
            }

            Flash::success(Lang::get(/*Successfully activated your account.*/'rainlab.user::lang.account.success_activation'));

            /*
             * Sign in the user
             */
            Auth::login($user, $this->useRememberLogin());
        } catch (Exception $ex) {
            if (Request::ajax()) throw $ex;
            else Flash::error($ex->getMessage());
        }
    }
}
