<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\StrategicInitiative;

/**
 * InitiativesInfo Component
 */
class InitiativesInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'initiativesInfo Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $slug = $this->param('slug');

        $initiative = StrategicInitiative::transWhere('slug', $slug)->first();

        if (is_null($initiative)) {
            $this->setStatusCode(404);

            return $this->controller->run('404');
        }

        $this->page['initiative'] = $initiative;
    }
}
