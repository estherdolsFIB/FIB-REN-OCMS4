<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class EmpresaRatio extends Model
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
        'description',
        'definition',
    ];
    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_empresa_ratios';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
    public $belongsTo = [
        'ratiogroup' => [EmpresaRatioGroup::class, 'key' => 'ratiogroups_id']
    ];
    public $hasMany = [
        'detail' => [EmpresaDetail::class, 'key' => 'id']
    ];
}
