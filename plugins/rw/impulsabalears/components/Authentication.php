<?php namespace RainLab\User\Components;

use Auth;
use Cms;
use Exception;
use Flash;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Request;
use NotFoundException;
use October\Rain\Support\Facades\Event;
use RainLab\User\Models\Setting as UserSettings;

/**
 * Authentication displays login forms
 */
class Authentication extends \RainLab\User\Components\Authentication
{
    public function onLogin()
    {
        try {
            $data = post();

            if (empty($data['email'])) {
                Flash::error(UserSettings::LOGIN_USERNAME == 'username' ? Lang::get('rw.impulsabalears::lang.errors.user') : Lang::get('rw.impulsabalears::lang.errors.email'));
                return;
            }

            if (empty($data['password'])) {
                Flash::error(Lang::get('rw.impulsabalears::lang.errors.password'));
                return;
            }

            $this->actionLogin();

            $locale = \RainLab\Translate\Classes\Translator::instance()->getLocale();
            if (array_key_exists('urlHash', $data)) {
                $link = Redirect::back()->withInput()->getTargetUrl();
                $link = str_replace("/$locale/", "", parse_url($link)['path']) . $data['urlHash'];
                return Redirect::to($link)->withInput();
            }

            return Redirect::back()->withInput();
        } catch (Exception $ex) {
            if (Request::ajax()) Flash::error(Lang::get('rw.impulsabalears::lang.account.invalid_user'));
            else Flash::error($ex->getMessage());
        }
    }

    public function onRecoverPassword()
    {
        if (!$this->usePasswordRecovery()) {
            throw new NotFoundException;
        }

        if ($response = $this->actionRecoverPassword()) {
            return $response;
        }

        if ($flash = Cms::flashFromPost(__("Please check your email. We have sent instructions to reset your password."))) {
            Flash::success($flash);
        }

        if ($redirect = Cms::redirectFromPost()) {
            return $redirect;
        }
    }
}
