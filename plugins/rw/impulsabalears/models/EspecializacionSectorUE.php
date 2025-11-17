<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class EspecializacionSectorUE extends Model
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
    public $table = 'rw_impulsabalears_especializacion_sectors_ue';
    public $implement = ['@RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'des',
        
    ];
    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
    public $hasMany = [
        'details' => [EspecializacionDetailUE::class, 'key' => 'id_sector_ue', 'otherKey' => 'id'],
    ];
}
