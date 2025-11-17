<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class IcgRegion extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];
    
    public $translatable = [
        'region',
    ];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_icg_regions';
    protected $primaryKey = 'nuts';
    public $incrementing = false;
    protected $keyType = 'string';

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
    ];

    public $hasMany = [
        'rankings' => [
            IcgRanking::class,
            'key' => 'nuts',
            'otherKey' => 'nuts'
        ],
        'rankingsicgs' => [
            IcgsRanking::class,
            'key' => 'nuts',
            'otherKey' => 'nuts'
        ],
        'radaricg' => [
            IcgRadarChart::class,
            'key' => 'nuts',
            'otherKey' => 'nuts'
        ],
    ];
}
