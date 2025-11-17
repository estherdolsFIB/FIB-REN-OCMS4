<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\PDF;
use Rw\Impulsabalears\Models\Program;

/**
 * ProgramsUs Component
 */
class ProgramsUs extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'programsUs Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $programs = Program::get();
        $memoria = PDF::where('key', 'memoria-nosotros')->first();
        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();

        $this->page['programs'] = $programs;
        $this->page['memoria'] = $memoria;
        $this->page['activeLocale'] = $activeLocale;
    }
}
