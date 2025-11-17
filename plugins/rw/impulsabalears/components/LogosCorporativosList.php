<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\CorporativeLogo;

/**
 * LogosCorporativosList Component
 */
class LogosCorporativosList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'logosCorporativosList Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $logos = CorporativeLogo::get();

        $this->page['logos'] = $logos;
    }
}
