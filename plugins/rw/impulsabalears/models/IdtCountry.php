<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class IdtCountry extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];
    
    public $translatable = [
        'country_desc',
    ];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_idt_countries';
    protected $primaryKey = 'country_code';
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $hasMany = [
        'idtregion' => [
            IdtRegion::class,
            'key' => 'country_code',
            'otherKey' => 'country_code'
        ],
    ];
}
