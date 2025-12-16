<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\NewInitiatives;
use RainLab\Translate\Classes\Translator;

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

    $initiative = NewInitiatives::where('slug', $slug)->first();

    if (!$initiative) {
        return $this->controller->run('404');
    }


    $initiative->translateContext(app()->getLocale());

    $this->page['initiative'] = $initiative;
}

}
