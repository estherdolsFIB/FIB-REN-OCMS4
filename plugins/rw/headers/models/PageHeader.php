<?php namespace RW\Headers\Models;

use Model;
use Cms\Classes\Theme;
use Cms\Classes\Page;

/**
 * Model
 */
class PageHeader extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];
    public $implement = ['@RainLab.Translate.Behaviors.TranslatableModel'];
    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_headers_page_headers';

    public $translatable = [
        'title',
        'subtitle',
    ];

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $attachOne = [
        'image' => ['RW\Utils\Classes\Helpers\File', 'delete' => true],
        'imageCA' => ['RW\Utils\Classes\Helpers\File', 'delete' => true]
    ];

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
