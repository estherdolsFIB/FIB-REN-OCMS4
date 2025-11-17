<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\Initiative;

/**
 * InitiativesUs Component
 */
class InitiativesUs extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'initiativesUs Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $initiatives = Initiative::get();

        $this->page['initiatives'] = $initiatives;
    }
}
