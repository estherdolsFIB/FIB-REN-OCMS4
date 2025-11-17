<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class IdtSpainResult extends Model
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
    public $table = 'rw_impulsabalears_idt_spain_results';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $belongsTo = [
        'idtregion' => [
            IdtRegion::class,
            'key' => 'leading_code',
            'otherKey' => 'nuts',
        ],
        'idtspainregion' => [
            IdtRegion::class,
            'key' => 'nuts',
            'otherKey' => 'nuts',
        ],
        'idtcountry' => [
            IdtCountry::class,
            'key' => 'leading_country_code',
            'otherKey' => 'country_code',
        ],
        'idtunit' => [
            IdtResultsUnit::class,
            'key' => 'results_units_id',
            'otherKey' => 'id',
        ],
        'idtdefinition' => [
            IdtDefinition::class,
            'key' => 'code',
            'otherKey' => 'code',
        ],
    ];
}
