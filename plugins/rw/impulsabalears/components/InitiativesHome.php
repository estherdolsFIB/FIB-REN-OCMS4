<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\NewInitiatives;

class InitiativesHome extends ComponentBase
{
    public $initiatives;

    public function componentDetails()
    {
        return [
            'name' => 'Initiatives Home',
            'description' => 'Muestra las 4 iniciativas estratégicas en la home'
        ];
    }

    public function onRun()
    {
        $this->initiatives = NewInitiatives::take(4)->get();
        $this->page['initiatives'] = $this->initiatives;
    }
}
