<?php namespace Rw\Impulsabalears\Components;

use Carbon\Carbon;
use Cms\Classes\ComponentBase;
use Illuminate\Support\Facades\DB;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\RenCase;

/**
 * EscaparateHomeList Component
 */
class EscaparateHomeList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'escaparateHomeList Component',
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

        $cases = RenCase::Where('is_frontpage',true)->orderBy('created_at', 'desc')->take(3)->get();

        $this->page['cases'] = $cases;

        $this->page['activeLocale'] = $activeLocale;        
        
        $isMobile = preg_match("/(iPod|iPhone|iPad|iPad.*Mobile|mobile|android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
        $this->page['isMobile'] = $isMobile;
    }
}
