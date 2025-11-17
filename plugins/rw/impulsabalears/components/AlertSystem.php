<?php namespace Rw\ImpulsaBalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\Aplication;

/**
 * AlertSystem Component
 */
class AlertSystem extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'AlertSystem Component',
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

        $solution = Aplication::transWhere('slug', $slug)->active()->whereHas('alertSystem')->first();

        if (is_null($solution)) {
            $this->setStatusCode(404);

            return $this->controller->run('404');
        }

        $this->page['solution'] = $solution;
    }
}
