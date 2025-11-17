<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class EspecializacionMunicipality extends Model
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
    public $table = 'rw_impulsabalears_especializacion_municipalities';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
    public $belongsTo = [
        'island' => [EspecializacionIsland::class, 'key' => 'id_island']
    ];
    
    public $hasMany = [
        'details' => [EspecializacionDetail::class, 'key' => 'id_municipality']
    ];
    
}
