<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\StaticText;

/**
 * StaticTexts Component
 */
class StaticTexts extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'staticTexts Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $texts = StaticText::get();

        $this->page['texts'] = $texts;
    }
}
