<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class EspecializacionBranch extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;
    public $implement = ['@RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'branch',
        
    ];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_especializacion_branches';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
    public $belongsTo = [
        'subsector' => [EspecializacionSubsector::class, 'key' => 'id_subsector']
    ];
    
    public $hasMany = [
        'details' => [EspecializacionDetail::class, 'key' => 'id_branch']
    ];    
}
