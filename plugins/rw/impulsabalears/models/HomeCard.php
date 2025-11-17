<?php namespace Rw\Impulsabalears\Models;

use Cms\Classes\Theme;
use Model;
use System\Models\File;

/**
 * Model
 */
class HomeCard extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'title',
        'link',
    ];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_home_cards';

    /**
     * @var array Validation rules
     */
    public $rules = [
        'title' =>'required',
    ];

    public $fillable = [
        'title',
        'link',
        'pdf_id',
        'page',
        'link_name_id',
    ];

    public $nullable = [
        'link',
        'pdf_id',
        'page',
    ];

    public $belongsTo = [
        'pdf' => [
            PDF::class,
            'key' => 'pdf_id'
        ],
        'link_name' => [
            LinkName::class,
            'key' => 'link_name_id'
        ],
    ];

    public $attachOne = [
        'background' => File::class,
    ];

    /**
     * Scope a query to only include active cards.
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
