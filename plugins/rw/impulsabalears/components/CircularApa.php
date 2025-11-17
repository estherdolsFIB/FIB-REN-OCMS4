<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\Apa;

/**
 * CircularApa Component
 */
class CircularApaList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'CircularApa Component',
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

        $cases = RenCase::orderBy('created_at', 'desc');
        $apas = Apa::get();
        $axes = Axis::get();

        $this->page['cases'] = $cases;
        $this->page['apas'] = $apas;
        $this->page['axes'] = $axes;



        $this->page['isMobile'] = $isMobile;

        //treim les 9 fitxes més recents
        $cases = RenCase::orderBy('id', 'desc')->paginate(9);

        //->where('published_at', '>', $nYears[0] - 1 . '-12-31') // filtres apas y axes
        $this->page['cases'] = $cases;
    }
}
