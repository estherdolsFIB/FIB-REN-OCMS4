<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\RenPinballDetail;
use Input;

/**
 * RenPinballDetails Component
 */
class RenPinballDetails extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'RenPinballDetails Component',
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

        $branches = RenPinballDetail::orderBy('activity_branch', 'ASC')->get();

        $this->page['branches'] = $branches;

        $this->page['activeLocale'] = $activeLocale;    
    }

    public function onFilter() {
        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();

        $rama = Input::get('selector_rama');

       // $rama = post('selector_rama');
        $branch = RenPinballDetail::where('id', $rama)->First();
        //dd($branch);
        
        $this->page['selected_branch'] = $branch;
        $this->page['activeLocale'] = $activeLocale;
    }
}
