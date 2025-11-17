<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class EspecializacionSubsector extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;
    public $implement = ['@RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'subsector',
        
    ];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_especializacion_subsectors';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
    public $belongsTo = [
        'sector' => [EspecializacionSector::class, 'key' => 'id_sector']
    ];
    
    public $hasMany = [
        'branches' => [EspecializacionBranch::class, 'key' => 'id_subsector'],
        'details' => [EspecializacionDetail::class, 'key' => 'id_subsector']
    ];
    
}
