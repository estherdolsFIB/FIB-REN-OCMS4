<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class Category extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'name',
        'description',
        ['slug', 'index' => true],
    ];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_categories';

    /**
     * @var array Validation rules
     */
    public $rules = [
        'name' => 'required',
        'slug' => 'required',
        'description' => 'required',
    ];

    public $fillable = [
        'name',
        'slug',
        'description',
    ];

    public $nullable = [
        'description',
    ];
}
