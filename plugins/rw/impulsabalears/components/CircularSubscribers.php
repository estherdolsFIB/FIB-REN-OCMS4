<?php namespace Rw\Impulsabalears\Components;
use RainLab\Translate\Classes\Translator;
use October\Rain\Support\Facades\Auth;
use Carbon\Carbon;
use October\Rain\Support\Facades\Flash;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\URL;

use Rw\Impulsabalears\Models\CircularLA;
use Rw\Impulsabalears\Models\CircularApa;
use Rw\Impulsabalears\Models\Apa;
use Rw\Impulsabalears\Models\CircularMailing;

use Cms\Classes\ComponentBase;

/**
 * CircularSubscribers Component
 */
class CircularSubscribers extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'circularSubscribers Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();
        $user = Auth::getUser();


        if (is_null($user)) {
            // Obtener la URL de la página estática "about"
            $pageUrl = URL::to('/area-privada/aplicaciones/circular');

            // Redirigir al usuario a la página "about"
            return Redirect::to($pageUrl);
        }

        $circularLAs = CircularLA::where('status','1')->orderBy('apa_id', 'asc')->orderBy('id', 'asc')->get();
        $circularApas = CircularApa::where('status','1')->orderBy('apa_id', 'asc')->get();
        $apas = Apa::orderBy('id', 'asc')->get();
        $subscribersInfo = CircularMailing::where('user_id',$user["id"])->get();
        $subscribers = CircularMailing::where('user_id',$user["id"])->select('dash_id')->get()->pluck('dash_id');

        $this->page['activeLocale'] = $activeLocale;
        $this->page['circularLAs'] = $circularLAs;
        $this->page['circularApas'] = $circularApas;
        $this->page['apas'] = $apas;
        $this->page['circularSubscribers'] = $subscribers;
        $this->page['circularSubscribersInfo'] = $subscribersInfo;

    }


    public function onSubmit()
    {
        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();
        $user = Auth::getUser();

        $apas_form = post("APA");
        $la_form = post("LA");

        $circularLAs = CircularLA::where('status','1')->orderBy('apa_id', 'asc')->orderBy('id', 'asc')->get();
        $apas = Apa::orderBy('id', 'asc')->get();
        $subscribersInfo = CircularMailing::where('user_id',$user["id"])->get();
        $subscribers = CircularMailing::where('user_id',$user["id"])->select('dash_id')->get()->pluck('dash_id');
        $subs = new CircularMailing;
        //eliminam registres de l'usuari actuals
        CircularMailing::where('user_id',$user["id"])->delete();
        //insertam valors nous
        if (!is_null($apas_form) && count($apas_form)>0) {
            foreach ($apas_form as $apa)
            {
                $subs->user_id = $user["id"];
                $subs->email = $user["email"];
                $subs->complet_name = $user["first_name"] . " " . $user["last_name"];
                $subs->dash_id = $apa;
                $subs->language = post("idioma");
                $subs->created_at = Carbon::now()->toDateTimeString();
                $subs->updated_at = Carbon::now()->toDateTimeString();
                $subs->save();
                $subs = new CircularMailing;
            }
        }

        if (!is_null($la_form) && count($la_form)>0) {
            foreach ($la_form as $la)
            {
                $subs->user_id = $user["id"];
                $subs->email = $user["email"];
                $subs->complet_name = $user["first_name"] . " " . $user["last_name"];
                $subs->dash_id = $la;
                $subs->language = post("idioma");
                $subs->created_at = Carbon::now()->toDateTimeString();
                $subs->updated_at = Carbon::now()->toDateTimeString();
                $subs->save();
                $subs = new CircularMailing;
            }
        }


        try {
            $mailchimp = new \MailchimpMarketing\ApiClient();

            $mailchimp->setConfig([
                'apiKey' => env('MAILCHIMP_API_KEY'),
                'server' => env('MAILCHIMP_SERVER_PREFIX')
            ]);

            $listId = env('MAILCHIMP_LIST_ID');
            $subscriberHash = md5(strtolower($user->email));
           // dd($user->email);

            $tags = [];
            foreach ($apas as $a) {
                $tags[]=[
                    'name'=>'Circular · APA ' . $a->id . " ES",
                    'status' => "inactive"
                ];
                $tags[]=[
                    'name'=>'Circular · APA ' . $a->id . " CA",
                    'status' => "inactive"
                ];
            }
            foreach ($circularLAs as $a) {
                $tags[]=[
                    'name'=>'Circular · LA ' . $a->id . " ES",
                    'status' => "inactive"
                ];
                $tags[]=[
                    'name'=>'Circular · LA ' . $a->id . " CA",
                    'status' => "inactive"
                ];
            }
            foreach ($apas as $a) {
                $tags[]=[
                    'name'=>'Circular · APA ' . $a->id . " " . post("idioma"),
                    'status' => (in_array("APA_". $a["id"],$apas_form) ? "active" : "inactive")
                ];
            }
            foreach ($circularLAs as $a) {
                $tags[]=[
                    'name'=>'Circular · LA ' . $a->id . " " . post("idioma"),
                    'status' => (in_array("LA_". $a["id"],$la_form) ? "active" : "inactive")
                ];
            }
            //dd($tags);
            $mailchimp->lists->updateListMemberTags($listId, $subscriberHash, [
                "tags" => $tags,
            ]);

            Flash::success(Lang::get('rw.impulsabalears::lang.success.circular_subscription'));

        } catch (Exception $e) {
            Flash::error(Lang::get('rw.impulsabalears::lang.errors.newsletter'));
            Log::error($e->getMessage());
        }

        $this->page['activeLocale'] = $activeLocale;
        $this->page['circularLAs'] = $circularLAs;
        $this->page['circularSubscribers'] = $subscribers;
        $this->page['circularSubscribersInfo'] = $subscribersInfo;

    }
}
