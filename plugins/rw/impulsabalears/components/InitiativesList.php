<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\NewInitiatives;

class InitiativesList extends ComponentBase
{
    public $initiatives;

    public function componentDetails()
    {
        return [
            'name'        => 'Initiatives List',
            'description' => 'Muestra todas las iniciativas con sus verticales y recursos'
        ];
    }

    public function onRun()
    {
        $this->initiatives = NewInitiatives::with('verticals.resources')->get();
        $this->page['initiatives'] = $this->initiatives;
    }
}
