<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class FocusActivity extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;
 public $implement = ['@RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'description',
        
    ];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_focus_activities';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
      public $hasMany = [
        // DETAILS (N) -> ACTIVITY (1)
        'details' => [FocusDetail::class, 'key' => 'activity_id'],
    ];
}
