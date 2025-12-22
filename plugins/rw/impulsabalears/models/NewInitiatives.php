<?php namespace Rw\Impulsabalears\Models;

use Model;
use Cms\Classes\Page;

class NewInitiatives extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable; // <-- NECESARIO PARA ORDENAR
    use \Rw\Utils\Classes\Traits\SortableRelations;
    use \October\Rain\Database\Traits\Sluggable;

    public $implement = [
        'RainLab.Translate.Behaviors.TranslatableModel',
        'RW.Utils.Behaviors.SeoExtendableModel'
    ];

    public $timestamps = false;

    public $table = 'rw_impulsabalears_new_initiatives';

    protected $slugs = [
        'slug' => 'name'
    ];

    public $translatable = [
        'name',
        'home_desc',
        'description',
        ['slug', 'index' => true],
    ];
    public $fillable = ['color'];

    // <-- Esto activa el reorder
    public $sortable = ['sort_order'];

    public $rules = [];

    /**
     * Relaciones nuevas
     */
    public $hasMany = [
        'verticals' => [
            InitiativesVerticals::class,
            'key' => 'init_id'
        ],
    ];

    /**
     * Relaciones heredadas del modelo antiguo
     */
    public $belongsToMany = [
        'interventions' => [
            Intervention::class,
            'table'    => 'rw_impulsabalears_init_interventions',
            'key'      => 'init_id',
            'otherKey' => 'interv_id',
        ],

        'featured_interventions' => [
            Intervention::class,
            'table'    => 'rw_impulsabalears_init_inter_featured',
            'key'      => 'init_id',
            'otherKey' => 'interv_id',
        ],

    ];

    public $pivotSortableRelations = [
        'questions' => 'pivot_sort_order'
    ];

    /**
     * URL traducida
     */
    public function getPageUrlAttribute()
    {
        $url = Page::url('aplicacion', ['slug' => $this->slug]);

        return $url;
    }

    public function getColorNaranjaAttribute()
    {
        return in_array($this->color, [
            'var(--color-primary)',
            'var(--color-secondary)',
        ]);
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
