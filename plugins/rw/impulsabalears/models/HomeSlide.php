<?php namespace Rw\Impulsabalears\Models;

use Cms\Classes\Theme;
use Model;
use October\Rain\Database\Traits\Sortable;
use October\Rain\Database\Traits\Validation;

/**
 * Model
 */
class HomeSlide extends Model
{
    use Validation;
    use Sortable;

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = ['title', 'description', 'link'];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_home_slides';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $attachOne = [
        'slide' => 'System\Models\File',
        'slideMobile' => 'System\Models\File',
    ];

    public function getImageAttribute()
    {
        if (empty($this->slide)) {
            return $this->title;
        }
        return '<img class="img-circle" style="height:50px;width: 50px;margin-right: 1em;" src="' . $this->slide->getThumb(10, 2, 'crop') . '">' . $this->title;
    }

    /**
     * Scope a query to only include active slides.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function getPageOptions($keyValue = null)
    {
        $theme = Theme::getActiveTheme();
        $withHeader = self::lists('page');

        $pages = $theme->listPages()
            ->filter(function ($page, $key) use ($withHeader) {
                return ! in_array(strtolower($page->baseFileName), $withHeader);
            })
            ->pluck('title', 'baseFileName')
            ->toArray();

        if (!is_null($keyValue)) {
            $headerPage = $this->where('page', $keyValue)
                ->first();
            $pages[(string)$headerPage->page] = $headerPage->page;
        }
        return $pages;
    }
}
