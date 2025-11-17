<?php namespace Rw\Impulsabalears\Models;

use Cms\Classes\Page;
use Model;

/**
 * Model
 */
class ImpulseCompany extends Model
{
    use \October\Rain\Database\Traits\Validation;

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'name',
        'slug',
        'description',
        'manager_quote',
        'manager_name',
        'manager_position',
    ];
    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_impulse_company';

    /**
     * @var array Validation rules
     */
    public $rules = [
        'name' => 'required',
        'slug' => 'required',
    ];

    public $fillable = [
        'name',
        'slug',
        'description',
        'manager_quote',
        'manager_name',
    ];

    public $nullable = [
        'manager_quote',
        'manager_name' ,
        'description',
    ];

    public $attachOne = [
        'image' => 'System\Models\File',
        'banner_image' => 'System\Models\File',
        'manager_image' => 'System\Models\File',
    ];

    public $belongsToMany = [
        'types' => [
            Type::class,
            'table'    => 'rw_impulsabalears_company_class',
            'key'      => 'company_id',
            'otherKey' => 'type_id'
        ]
    ];

    //para traducir las urls internas
    public function getPageUrlAttribute()
    {
        $url = Page::url('patronos', ['slug' => $this->slug]);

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
