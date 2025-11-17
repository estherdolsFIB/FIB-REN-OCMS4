<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class IdtDetail extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];
    
    public $translatable = [
        'desc_idt',
    ];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_idt_details';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $belongsTo = [
        'idtregion' => [
            IdtRegion::class,
            'key' => 'nuts',
            'otherKey' => 'nuts',
        ],
        'idtset' => [
            IdtSet::class,
            'key' => 'set_code',
            'otherKey' => 'set_code',
        ],
    ];
}
