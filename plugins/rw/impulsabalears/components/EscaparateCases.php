<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\RenCase;

/**
 * EscaparateCases Component
 */
class EscaparateCases extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'EscaparateCases Component',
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

        $case = RenCase::transWhere('slug', $slug)->first();

        $this->page['case'] = $case;

        $translator = Translator::instance();

        $activeLocale = $translator->getLocale();

        $isMobile = preg_match("/(iPod|iPhone|iPad|iPad.*Mobile|mobile|android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);

        $this->page['isMobile'] = $isMobile;
        $this->page['activeLocale'] = $activeLocale;

    }
}
