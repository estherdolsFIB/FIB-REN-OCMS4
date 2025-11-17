<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\RenVoice;

/**
 * VoicesHomeList Component
 */
class VoicesHomeList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'VoicesHomeList Component',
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


        $voices = RenVoice::where('top3',1)->orderBy('sort_order','asc')->take(3)->get();


        $this->page['voices'] = $voices;

        $this->page['totalvoices'] = RenVoice::count();

        $this->page['activeLocale'] = $activeLocale;
    }
}
