<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class EspecializacionDetailMunicipality extends Model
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
    public $table = 'rw_impulsabalears_especializacion_esp_details_municipalities';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
    public $belongsTo = [
        'municipality' => [EspecializacionMunicipality::class, 'key' => 'id_municipality'],
        'sectorbal' => [EspecializacionSectorBalear::class, 'key' => 'id_sectors_balear']
    ];
}
