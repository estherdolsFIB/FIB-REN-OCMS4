<?php namespace Rw\Impulsabalears\Components;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\CIHHackathon;

use Cms\Classes\ComponentBase;

/**
 * CIHHackathonInfo Component
 */
class CIHHackathonInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'CIHHackathonInfo Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();

        $this->page['activeLocale'] = $activeLocale;  

        $hackathons_reN = CIHHackathon::where('active','1')->orderBy('id', 'desc')->get();
        $this->page['hackathons_reN'] = $hackathons_reN;
    }
}
