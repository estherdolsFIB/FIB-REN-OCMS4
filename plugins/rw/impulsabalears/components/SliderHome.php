<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\HomeSlide;

/**
 * SliderHome Component
 */
class SliderHome extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'sliderHome Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $slides = HomeSlide::active()->get();

        $this->page['slides'] = $slides;
    }
}
