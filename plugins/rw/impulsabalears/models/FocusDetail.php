<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class FocusDetail extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_focus_details';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
     public $belongsTo = [
        'ecosystem' => [Ecosystem::class, 'key' => 'ecosystem_id'],
        'territory' => [EspecializacionIsland::class, 'key' => 'territory_id'],
        'activity' => [FocusActivity::class, 'key' => 'activity_id'],
    ];
}
