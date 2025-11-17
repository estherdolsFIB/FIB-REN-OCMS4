<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\CorporativeVideo;

/**
 * VideosCorporativosList Component
 */
class VideosCorporativosList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'videosCorporativosList Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $videos = CorporativeVideo::get();

        $this->page['videos'] = $videos;
    }
}
