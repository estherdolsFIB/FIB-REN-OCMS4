<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class CircularLA extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    public $implement = [
        'RainLab.Translate.Behaviors.TranslatableModel',
    ];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_circular_las';

    /**
     * @var array Validation rules
     */
    public $rules = [
        //'apa_id'      => 'required',
        'title'      => 'required',
        'direction'      => 'required',
        'speed'      => 'required',
        'last_update'      => 'required',
    ];

    public $translatable = [
        'dashboard',
        'title',
    ];

}
