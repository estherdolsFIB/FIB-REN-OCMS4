<?php namespace Rw\Impulsabalears\Middleware;

use Flash;
use Closure;
use Illuminate\Support\Facades\Lang;
use October\Rain\Exception\ApplicationException;
use ReCaptcha\ReCaptcha;
use Alxy\Captcha\Models\Settings;
use October\Rain\Exception\AjaxException;

class CaptchaMiddleware extends \Alxy\Captcha\Middleware\CaptchaMiddleware {

    /**
     * Run the request filter.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if ($request->exists('g-recaptcha-response') && !env('APP_DEBUG'))
        {
            $recaptcha = new ReCaptcha( Settings::get('secret_key') );

            /**
             * Verify the reponse, pass user's IP address
             */
            $response = $recaptcha->verify(
                $request->input('g-recaptcha-response'),
                $request->ip()
            );

            /**
             * Fail, if the response isn't OK
             */
            if (! $response->isSuccess()) {
                if ($request->ajax()) {
//                    throw new AjaxException( $response->getErrorCodes() );
//                    throw new ApplicationException( $response->getErrorCodes() );
                    throw new ApplicationException(Lang::get('rw.impulsabalears::lang.errors.captcha'));
                } else {
                    foreach ($response->getErrorCodes() as $code) {
                        Flash::error( $code );
                    }

                    return redirect()->back()->withInput();
                }
            }
        }

        /**
         * Handle request
         */
        return $next($request);
    }

}
