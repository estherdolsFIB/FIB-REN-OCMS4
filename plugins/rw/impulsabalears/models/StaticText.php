<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class StaticText extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = ['content'];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_static_texts';

    /**
     * @var array Validation rules
     */
    public $rules = [
        'key'      => 'required',
        'content'  => 'required',
    ];

    public $fillable = [
        'key',
        'content',
    ];
}
