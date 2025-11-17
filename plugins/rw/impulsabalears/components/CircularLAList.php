<?php namespace Rw\Impulsabalears\Components;

use Carbon\Carbon;
use Cms\Classes\ComponentBase;
use Illuminate\Support\Facades\DB;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\CircularLA;
use Rw\Impulsabalears\Models\Apa;

/**
 * CircularLAList Component
 */
class CircularLAList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'CircularLAList Component',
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

        $circularLAs = CircularLA::where('status','1')->orderBy('apa_id', 'asc')->orderBy('id', 'asc')->get();
        $apas = Apa::orderBy('id', 'asc')->get();

        $this->page['activeLocale'] = $activeLocale;
        $this->page['circularLAs'] = $circularLAs;
        $this->page['apas'] = $apas;

        //URL parameter
        $url = request()->get('dashboard');
        $this->page['dashboard'] = $url;
        //si es url directe, enviam per paràmetre la url de powerbi
        $db_powerBI_LA = '';
        if (request()->get('dashboard') !='' && explode('_',$url)[0]=='LA') 
        {
            $db_powerBI_LA = CircularLA::where('id',explode('_',$url)[1])->first(); 
            $this->page['powerBI'] = $db_powerBI_LA;
        }

       

        //dd($circularApas);
    }
}
