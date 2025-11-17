<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\UsTab;

/**
 * TabsUs Component
 */
class TabsUs extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'tabsUs Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $tabs = UsTab::get();

        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();

        $this->page['tabs'] = $tabs;
        $this->page['activeLocale'] = $activeLocale;
    }
}
