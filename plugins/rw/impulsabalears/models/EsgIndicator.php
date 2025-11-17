<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class EsgIndicator extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'ind_title',
        'ind_desc',
        'units'
    ];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_esg_indicators';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $belongsTo = [
        'subtopic' => [
            EsgSubtopic::class,
            'key' => 'subtopic_id', // La clave foránea en EsgIndicator
            'otherKey' => 'id', // La clave primaria en EsgSubtopic
        ],
    ];
}
