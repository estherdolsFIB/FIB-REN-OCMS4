<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\FocusApp;

/**
 * FocusAppList Component
 */
class FocusAppList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'FocusAppList Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $focusApps = FocusApp::active()->get();

        $this->page['focusApps'] = $focusApps;
    }
}
