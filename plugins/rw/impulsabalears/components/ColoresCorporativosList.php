<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\CorporativeColor;

/**
 * ColoresCorporativosList Component
 */
class ColoresCorporativosList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'coloresCorporativosList Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $colors = CorporativeColor::get();

        $this->page['colors'] = $colors;
    }
}
