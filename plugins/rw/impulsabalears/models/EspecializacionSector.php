<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class EspecializacionSector extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;
    public $implement = ['@RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'sector',
        
    ];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_especializacion_sectors';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
    public $hasMany = [
        'details' => [EspecializacionDetail::class, 'key' => 'id_sector'],
        'subsectors' => [EspecializacionSubsector::class, 'key' => 'id_sector']
    ];
    
}
