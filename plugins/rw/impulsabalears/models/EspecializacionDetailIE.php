<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class EspecializacionDetailIE extends Model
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
    public $table = 'rw_impulsabalears_especializacion_esp_details_ie';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
    public $belongsTo = [
        // nuts de la fila → nuts del país (dos letras)
        'country'  => [EspecializacionCountry::class, 'key' => 'nuts', 'otherKey' => 'nuts'],
        // mantener misma FK que usas en UE
        'sectorue' => [EspecializacionSectorUE::class, 'key' => 'id_sector_ue'],

        'ecosystem' => [Ecosystem::class, 'key' => 'id_sector_ue', 'otherKey' => 'id'],
    ];
}
