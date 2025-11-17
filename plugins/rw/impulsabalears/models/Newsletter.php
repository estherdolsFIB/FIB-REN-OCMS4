<?php namespace Rw\Impulsabalears\Models;

use Model;
use System\Models\File;

/**
 * Model
 */
class Newsletter extends Model
{
    use \October\Rain\Database\Traits\Validation;


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_newsletters';

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'number',
        'title',
        'content',
    ];

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $attachOne = [
        'photo' => File::class,
        'html_es' => File::class,
        'html_ca' => File::class,
    ];

    public function getTitleStripAttribute()
    {
        return strip_tags($this->title);
    }
}
