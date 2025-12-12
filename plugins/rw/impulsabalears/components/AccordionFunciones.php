<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\Member;
use Rw\Impulsabalears\Models\UsFunction;

/**
 * AccordionFunciones Component
 */
class AccordionFunciones extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'accordionFunciones Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $types = UsFunction::where('id', '!=', 1)->get();
        $funcMembers = Member::has('functions')->get();
        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();

        $director = UsFunction::where('id', '1')->get();

        $this->page['funcTypes'] = $types;
        $this->page['funcMembers'] = $funcMembers;
        $this->page['activeLocale'] = $activeLocale;

        $this->page['director'] = $director;
    }
}
