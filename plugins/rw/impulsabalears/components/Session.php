<?php namespace Rw\Impulsabalears\Components;

use Flash;
use Redirect;
use Lang;
use Request;
use Auth;

class Session extends \RainLab\User\Components\Session
{
    public function onLogout()
    {
        $user = Auth::user();

        if (Auth::isImpersonator()) {
            Auth::stopImpersonate();
        } else {
            Auth::logout();
            Request::session()->invalidate();
            Request::session()->regenerateToken();
        }

        if ($user) {
            if ($event = $this->fireSystemEvent('rainlab.user.logout', [$user])) {
                return $event;
            }
        }

        Flash::success(Lang::get('rw.impulsabalears::lang.session.logout'));

        if ($redirectUrl = post('redirect', Request::fullUrl())) {
            return Redirect::to($redirectUrl);
        }
    }
}
