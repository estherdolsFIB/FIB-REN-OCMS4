<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\ImpulseCompany;

/**
 * PatronosInfo Component
 */
class PatronosInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'patronosInfo Component',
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
        $patrono = ImpulseCompany::transWhere('slug', $slug)->firstOrFail();

        $this->page['patrono'] = $patrono;
    }
}
