<?php namespace Rw\Impulsabalears\Components;

use ApplicationException;
use Illuminate\Support\Facades\Mail;
use Lang;
use RainLab\User\Models\Setting as UserSettings;
use RainLab\User\Models\User as UserModel;
use ValidationException;
use Validator;
use Illuminate\Support\Facades\App;
use Flash;
use Auth;
use ReCaptcha\ReCaptcha;
use Alxy\Captcha\Models\Settings;
use Cms\Facades\Cms;
use Illuminate\Support\Facades\Password;
use Request;

/**
 * Account Component
 */
class ResetPassword extends \RainLab\User\Components\ResetPassword
{
    public function onRestorePassword()
    {
        $data = post();

        $rules = [
            'email' => 'required|email|between:6,255'
        ];

        $validation = Validator::make(post(), $rules);
        if ($validation->fails()) {
            throw new ValidationException($validation);
        }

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

        $user = UserModel::where('email', post('email'))->first();
        if (!$user || $user->is_guest) {
            throw new ApplicationException(Lang::get(/*A user was not found with the given credentials.*/'rainlab.user::lang.account.invalid_user'));
        }

        $userActivation = UserSettings::get('activate_mode') == UserSettings::ACTIVATE_USER;
        if ($userActivation && is_null($user->activated_at)) {
            throw new ApplicationException(Lang::get('rw.impulsabalears::lang.account.inactive_user'));
        }

        $token = Password::createToken($user);

        $link = $user->passwordResetUrl ?: Cms::entryUrl('resetPassword');
        $link .= str_contains($link, '?') ? '&' : '?';
        $link .= http_build_query([
            'reset' => $token,
            'email' => $user->getEmailForPasswordReset()
        ]);

        $data = [
            'name' => $user->first_name,
            'lastname' => $user->last_name,
            'username' => $user->username,
            'link' => $link,
            'code' => Password::createToken($user)
        ];

        if (App::getLocale() == "es") {
            $mailToSend = "rw.impulsabalears::mail.reset_passwdes";
        } elseIf (App::getLocale() == "ca") {
            $mailToSend = "rw.impulsabalears::mail.reset_passwdca";
        }

        Mail::send($mailToSend, $data, function($message) use ($user) {
            $message->to($user->email, $user->full_name);
        });

        Flash::success(Lang::get('rw.impulsabalears::lang.success.sent_mail_reset'));
    }

    public function onResetPassword()
    {
        $rules = [
            'code'     => 'required',
            'password' => 'required|between:' . UserModel::getMinPasswordLength() . ',255'
        ];

        $validation = Validator::make(post(), $rules);
        if ($validation->fails()) {
            throw new ValidationException($validation);
        }

        $errorFields = ['code' => Lang::get(/*Invalid activation code supplied.*/'rainlab.user::lang.account.invalid_activation_code')];

        /*
         * Break up the code parts
         */
        $parts = explode('!', post('code'));
        if (count($parts) != 2) {
            throw new ValidationException($errorFields);
        }

        list($userId, $code) = $parts;

        if (!strlen(trim($userId)) || !strlen(trim($code)) || !$code) {
            throw new ValidationException($errorFields);
        }

        if (!$user = Auth::findUserById($userId)) {
            throw new ValidationException($errorFields);
        }

        if (!$user->attemptResetPassword($code, post('password'))) {
            throw new ValidationException($errorFields);
        }

        // Check needed for compatbility with legacy systems
        if (method_exists(\RainLab\User\Classes\AuthManager::class, 'clearThrottleForUserId')) {
            Auth::clearThrottleForUserId($user->id);
        }

        Flash::success(Lang::get('rw.impulsabalears::lang.success.reset_success'));
    }

    /**
     * Returns a link used to reset the user account.
     * @return string
     */
    protected function makeResetUrl($code)
    {
        $params = [
            $this->property('paramCode') => $code
        ];

        if ($pageName = $this->property('resetPage')) {
            $url = $this->pageUrl($pageName, $params);
        }
        else {
            $url = $this->pageUrl('index', $params);
        }

        if (strpos($url, $code) === false) {
            $url .= '?reset=' . $code;
        }

        return $url;
    }
}
