<?php namespace Rw\Impulsabalears\Components;


use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\RenVoice;

/**
 * VoiceDetail Component
 */
class VoiceDetail extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'VoiceDetail Component',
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

        $translator = Translator::instance();

        $activeLocale = $translator->getLocale();

        $voice = RenVoice::transWhere('slug', $slug)->first();

        $this->page['voice'] = $voice;

        $this->page['activeLocale'] = $activeLocale;
    }
}
