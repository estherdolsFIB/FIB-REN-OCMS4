<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class EspecializacionSectorBalear extends Model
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
    public $table = 'rw_impulsabalears_especializacion_sectors_balears';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
    public $hasMany = [
        'detailsIslands' => [EspecializacionDetailIsland::class, 'key' => 'id_sectors_balear'],
        'detailsMunicipalities' => [EspecializacionDetailMunicipality::class, 'key' => 'id_sectors_balear']
    ];
}
