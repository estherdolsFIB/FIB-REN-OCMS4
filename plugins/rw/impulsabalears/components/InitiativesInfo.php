<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\NewInitiatives;
//use RainLab\Translate\Classes\Translator;

class InitiativesInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'InitiativesInfo',
            'description' => 'Carga la información detallada de una iniciativa estratégica'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $slug = $this->param('slug');

        if ($slug==null){
            $slug=$this->property('slug');
        }

        $initiative = NewInitiatives::transWhere('slug', $slug)->first();
        if ($this->property('slug') !=null) { 
            $initiative = NewInitiatives::transWhere('slug', $slug)->first();
        }

        if (is_null($initiative)) {
            $this->setStatusCode(404);
            return $this->controller->run('404');
        }

        
        //$translator = Translator::instance();
        //$activeLocale = $translator->getLocale();

        $this->page['initiative'] = $initiative;
        //$this->page['activeLocale'] = $activeLocale;

    }
}
