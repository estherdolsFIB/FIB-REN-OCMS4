<?php namespace Rw\Impulsabalears\Models;

use Cms\Classes\Page;
use Model;

/**
 * Model
 */
class StrategicInitiative extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;
    use \Rw\Utils\Classes\Traits\SortableRelations;

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'name',
        'short_description',
        'description',
        ['slug', 'index' => true]
    ];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_strategic_initiatives';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $belongsToMany = [
        'interventions' => [
            Intervention::class,
            'table'    => 'rw_impulsabalears_init_interventions',
            'key'      => 'init_id',
            'otherKey' => 'interv_id'
        ],
        'featured_interventions' => [
            Intervention::class,
            'table'    => 'rw_impulsabalears_init_inter_featured',
            'key'      => 'init_id',
            'otherKey' => 'interv_id'
        ],
        'questions' => [
            Question::class,
            'table'    => 'rw_impulsabalears_init_qns',
            'key'      => 'initiative_id',
            'otherKey' => 'question_id',
            'pivot'    => ['pivot_sort_order'],
            'order' => 'pivot_sort_order',
        ],
    ];

    public $pivotSortableRelations = [
        'questions' => 'pivot_sort_order'
    ];

    //para traducir las urls internas
    public function getPageUrlAttribute()
    {
        $url = Page::url('iniciativas', ['slug' => $this->slug]);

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
