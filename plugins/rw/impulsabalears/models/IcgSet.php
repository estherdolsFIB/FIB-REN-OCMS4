<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class IcgSet extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];
    
    public $translatable = [
        'set_name',
    ];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_icg_sets';
    protected $primaryKey = 'set_code';
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $hasMany = [
        'radaricg' => [
            IcgRadarChart::class,
            'key' => 'set_code',
            'otherKey' => 'nuts'
        ],
    ];
}
