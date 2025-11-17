<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class IcgRanking extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];
    
    public $translatable = [
        'desc_icg'
    ];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_icg_rankings';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    

    public $belongsTo = [
        'icgcountry' => [
            IcgCountry::class,
            'key' => 'country_code',
            'otherKey' => 'country_code',
        ],
        'icgregion' => [
            IcgRegion::class,
            'key' => 'nuts',
            'otherKey' => 'nuts',
        ]
    ];
}
