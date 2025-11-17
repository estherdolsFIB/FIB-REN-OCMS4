<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class Quote extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_us_quotes';

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'quote',
    ];

    /**
     * @var array Validation rules
     */
    public $rules = [
        'quote'      => 'required',
    ];

    public $fillable = [
        'quote',
    ];
}
