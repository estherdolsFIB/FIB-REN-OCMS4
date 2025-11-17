<?php namespace Rw\Impulsabalears\Models;

use Model;
use System\Models\File;
use Cms\Classes\Page;

/**
 * Model
 */
class RenCase extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \Rw\Utils\Classes\Traits\SortableRelations;

    public $implement = [
        'RainLab.Translate.Behaviors.TranslatableModel',
    ];
    

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_ren_cases';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    protected $slugs = [
        'slug' => 'title'
    ];  
    
    public $attachOne = [
        'photo' => File::class,
        'fileupload1' => File::class,
        'fileupload2' => File::class,
        'fileupload3' => File::class,
        'fileupload4' => File::class
    ];

    public $translatable = [
        'statement',
        'title',
        'phrase',
        'company_desc',
        'challenges',
        'solutions',
        'results',
        ['slug', 'index' => true],
    ];

    //foreign Key Company

    public $belongsTo = [
        'company' => [
            ImpulseCompany::class,
            'key' => 'company_id',
            'otherKey' => 'id'
        ],
    ];

    public $belongsToMany = [
        
        'apas' => [
            Apa::class,
            'table'    => 'rw_impulsabalears_ren_apa_cases',
            'key'      => 'case_id',
            'otherKey' => 'apa_id',
            'pivot'    => ['pivot_sort_order'],
            'order' => 'pivot_sort_order',
        ],
        
        'axes' => [
            Axis::class,
            'table'    => 'rw_impulsabalears_ren_axis_cases',
            'key'      => 'case_id',
            'otherKey' => 'axis_id'
        ],
    ];

    public $pivotSortableRelations = [
        'apas' => 'pivot_sort_order'
    ];


    public function getApas()
    {
        return $this->belongsToMany(Apa::class,'apa_case');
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
