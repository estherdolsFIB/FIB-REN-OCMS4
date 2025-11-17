<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class TalentSankeyDetail extends Model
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
    public $table = 'rw_impulsabalears_talent_sankey_details';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $belongsTo = [
        'sankey' => [
            TalentSankey::class,
            'key' => 'sankey_id',
            'otherKey' => 'id'
        ],
        'offerTable' => [
            TalentOffer::class,
            'key' => 'offer',
            'otherKey' => 'id'
        ],
        'demandTable' => [
            TalentDemand::class,
            'key' => 'demand',
            'otherKey' => 'id'
        ],
    ];
}
