<?php namespace Rw\Impulsabalears\Models;

use Model;
use System\Models\File;

/**
 * Model
 */
class UsTab extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_us_tabs';

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'name',
        'content',
    ];

    /**
     * @var array Validation rules
     */
    public $rules = [
        'name'      => 'required',
    ];

    public $fillable = [
        'name',
        'content',
    ];

    public $nullable = [
        'content',
    ];

    public $attachOne = [
        'image_es' => File::class,
        'image_ca' => File::class
    ];
}
