<?php namespace Rw\Impulsabalears\Components;

use Carbon\Carbon;
use Cms\Classes\ComponentBase;
use Illuminate\Support\Facades\DB;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\RenVoice;

/**
 * VoicesList Component
 */
class VoicesList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'VoicesList Component',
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


        $voices = RenVoice::orderBy('sort_order','asc')->paginate(12);


        $this->page['voices'] = $voices;

        $this->page['activeLocale'] = $activeLocale;
    }

    public function onPartialPagination()
    {
        $translator = Translator::instance();

        $activeLocale = $translator->getLocale();


        $voices = RenVoice::paginate(9);


        $this->page['voices'] = $voices;

        $this->page['activeLocale'] = $activeLocale;
    }
}
