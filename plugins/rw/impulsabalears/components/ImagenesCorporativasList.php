<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\CorporativeImage;

/**
 * ImagenesCorporativasList Component
 */
class ImagenesCorporativasList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'imagenesCorporativasList Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $images = CorporativeImage::paginate(9);

        $this->page['images'] = $images;
    }

    public function onPartialPagination()
    {
        $page = post('page');
        $images = CorporativeImage::paginate(9);

        $this->page['images'] = $images;
    }
}
