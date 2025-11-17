<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class RenPinballDetail extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */

     public $implement = [
        'RainLab.Translate.Behaviors.TranslatableModel',
    ];

    public $timestamps = false;


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_ren_pinball_details';


    public $translatable = [
        'activity_branch',
    ];

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
}
