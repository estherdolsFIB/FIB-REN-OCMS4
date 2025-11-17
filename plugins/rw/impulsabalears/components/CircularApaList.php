<?php namespace Rw\Impulsabalears\Components;

use Carbon\Carbon;
use Cms\Classes\ComponentBase;
use Illuminate\Support\Facades\DB;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\CircularApa;
use Rw\Impulsabalears\Models\Apa;

/**
 * CircularApa Component
 */
class CircularApaList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'CircularApa Component',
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

        $circularApas = CircularApa::where('status','1')->orderBy('apa_id', 'asc')->get();
        $apas = Apa::orderBy('id', 'asc')->get();

        $this->page['circularApas'] = $circularApas;
        $this->page['apas'] = $apas;
        
        //URL parameter
        $url = request()->get('dashboard');
        $this->page['dashboard'] = $url;
        //si es url directe, enviam per paràmetre la url de powerbi
        $db_powerBI_APA;
        if (request()->get('dashboard') !='' && explode('_',$url)[0] == "APA") 
        {
            $db_powerBI_APA = CircularApa::where('id',explode('_',$url)[1])->first();
            $this->page['powerBI'] = $db_powerBI_APA;
            //dd($db_powerBI_APA);
        }

        

        //dd($circularApas);
    }
}
