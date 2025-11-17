<?php namespace Rw\Impulsabalears\Models;

use Model;
use System\Models\File;

/**
 * Model
 */
class Article extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'title',
        'subtitle',
        'content',
        ['slug', 'index' => true],
    ];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_articles';

    /**
     * @var array Validation rules
     */
    public $rules = [
        'title' => 'required|string',
        'slug' => 'required|string',
    ];

    public $attachOne = [
        'photo' => File::class,
        'photo_ca' => File::class,
        'pdf_es' => File::class,
        'pdf_ca' => File::class
    ];

    public function getTitleStripAttribute()
    {
        return strip_tags($this->title);
    }

    public function getSubtitleStripAttribute()
    {
        return strip_tags($this->subtitle);
    }

    public static function translateParams($params, $oldLocale, $newLocale) {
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
