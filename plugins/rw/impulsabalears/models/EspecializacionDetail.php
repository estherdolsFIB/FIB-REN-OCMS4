<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class EspecializacionDetail extends Model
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
    public $table = 'rw_impulsabalears_especializacion_details';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
    public $belongsTo = [
        'island' => [EspecializacionIsland::class, 'key' => 'id_island'],
        'municipality' => [EspecializacionMunicipality::class, 'key' => 'id_municipality'],
        'sector' => [EspecializacionSector::class, 'key' => 'id_sector'],
        'subsector' => [EspecializacionSubsector::class, 'key' => 'id_subsector'],
        'branch' => [EspecializacionBranch::class, 'key' => 'id_branch']
    ];
    
}
