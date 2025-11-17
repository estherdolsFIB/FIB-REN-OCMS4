<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class EmpresaDetail extends Model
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
    public $table = 'rw_impulsabalears_empresa_details';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
    public $belongsTo = [
        'ratio' => [EmpresaRatio::class, 'key' => 'ratios_id'],
        'clasification' => [EmpresaClasification::class, 'key' => 'clasifications_id']
    ];
    
}
