<?php namespace Rw\Impulsabalears\Models;

use Cms\Classes\Page;
use Model;
use October\Rain\Database\Builder;

/**
 * Model
 */
class Aplication extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;
    use \October\Rain\Database\Traits\Sluggable;

    public $implement = [
        'RainLab.Translate.Behaviors.TranslatableModel',
        'RW.Utils.Behaviors.SeoExtendableModel'
    ];

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_aplications';

    /**
     * @var array Validation rules
     */
    public $rules = [
        'title' => 'required|string',
        'slug' => 'required|string',
        'definition' => 'required',
        'offering' => 'required',
    ];

    protected $slugs = [
        'slug' => 'title'
    ];

    public $translatable = [
        'title',
        ['slug', 'index' => true],
        'short_description',
        'definition',
        'offering',
        'comment',
        'iframe',
    ];

    public $attachOne = [
        'icon' => 'System\Models\File',
    ];

    public $hasOne = [
        'alertSystem' => [
            AlertSystem::class,
            'key' => 'aplication_id',
            'otherKey' => 'id',
        ],
    ];

    public $hasMany = [
        'contentCategories' => [
            AplicationContentCategory::class,
            'key' => 'aplication_id',
            'otherKey' => 'id'
        ],
        'contents' => [
            AplicationContent::class,
            'key' => 'aplication_id',
            'otherKey' => 'id'
        ],
        'resources' => AplicationResource::class,
    ];

    public function scopeActive(Builder $query) : Builder
    {
        return $query->where('is_active', true);
    }

    //para traducir las urls internas
    public function getPageUrlAttribute()
    {
        $url = Page::url('aplicacion', ['slug' => $this->slug]);

        return $url;
    }

    //translate slugs in url
    public static function translateParams($params, $oldLocale, $newLocale)
    {
        $newParams = $params;
        foreach ($params as $paramName => $paramValue) {
            $records = self::transWhere($paramName, $paramValue, $oldLocale)->first();
            if ($records) {
                $records->translateContext($newLocale);
                $newParams[$paramName] = $records->$paramName;
            }
        }
        return $newParams;
    }
}
