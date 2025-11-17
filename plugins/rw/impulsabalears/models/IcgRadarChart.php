<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class IcgRadarChart extends Model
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
    public $table = 'rw_impulsabalears_icg_radarcharts';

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
        ],
        'icgset' => [
            IcgSet::class,
            'key' => 'nuts',
            'otherKey' => 'set_code',
        ]
    ];
}
