<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class Axis extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    public $implement = [
        'RainLab.Translate.Behaviors.TranslatableModel'
    ];

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_axes';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $translatable = [
        'description',
    ];

    public $belongsToMany = [
        
        'cases' => [
            RenCase::class,
            'table'    => 'rw_impulsabalears_ren_axis_cases',
            'key'      => 'axis_id',
            'otherKey' => 'case_id'
        ],
    ];
}
