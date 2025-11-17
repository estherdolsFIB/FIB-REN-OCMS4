<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class EmpresaS1Detail extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;
    public $implement = ['@RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'name',
        
    ];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_empresas1_details';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
    public $belongsTo = [
        'company' => [EmpresaS1Company::class, 'key' => 'companies_id'],
        'sector' => [EmpresaS1Sector::class, 'key' => 'sectors_id']
    ];
}
