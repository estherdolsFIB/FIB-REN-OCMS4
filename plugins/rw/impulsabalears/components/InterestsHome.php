<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\HomeInterest;

/**
 * InterestsHome Component
 */
class InterestsHome extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'interestsHome Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $interests = HomeInterest::active()->get();

        $this->page['interests'] = $interests;
    }
}
