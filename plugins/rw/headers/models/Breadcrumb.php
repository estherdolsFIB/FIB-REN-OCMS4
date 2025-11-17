<?php namespace RW\Headers\Models;

use Event;
use Model;
use Cms\Classes\Theme;
use Cms\Classes\Page;

/**
 * Model
 */
class Breadcrumb extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;
    use \RW\Utils\Classes\Traits\Activatable;

    protected $dates = ['deleted_at'];
    public $implement = ['@RainLab.Translate.Behaviors.TranslatableModel'];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_headers_breadcrumbs';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $translatable = [
        'breadcrumb',
    ];

    public $belongsTo = [
        'parentPage' => [ 'RW\Headers\Models\Breadcrumb',
            'key' => 'page_id',
            'otherKey' => 'id'
        ]
    ];

    public $hasMany = [
        'childPage' => [ 'RW\Headers\Models\Breadcrumb',
            'key' => 'page_id',
            'otherKey' => 'id'
        ]
    ];

    public function getPageOptions($keyValue = null)
    {
        $theme = Theme::getActiveTheme();
        $withBreadCrumb = self::lists('page');

        $pages = $theme->listPages()
            ->filter(function ($page) use ($withBreadCrumb) {
                return ! in_array(strtolower($page->baseFileName), $withBreadCrumb);
            })
            ->pluck('title', 'baseFileName')
            ->toArray();

        if (!is_null($keyValue)) {
            $breadCrumbPage = $this->where('page', $keyValue)
                ->first();
            $pages[(string)$breadCrumbPage->page] = $breadCrumbPage->page;
        }
        return $pages;
    }

    public function getTypeOptions()
    {
        $res = ['cms' => 'Cms'];
        $types = Event::fire('rw.breadcrumbs.types');

        if (is_array($types) && count($types) > 0) {
            $res = array_merge($res, $types[0]);
        }

        return $res;
    }
}
