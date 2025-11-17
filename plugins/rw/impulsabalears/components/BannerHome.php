<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\HomerBanner;
use Rw\Impulsabalears\Models\ImpulseCompany;

/**
 * BannerHome Component
 */
class BannerHome extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'bannerHome Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $banners = ImpulseCompany::where('is_patrono', 1)->get();

        $this->page['banners'] = $banners;
    }
}
