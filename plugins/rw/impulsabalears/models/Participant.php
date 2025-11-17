<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class Participant extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_session_participants';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $translatable = [
        'company',
    ];

    public $belongsTo = [
        'serie' => [
            Serie::class,
            'key' => 'serie_id',
            'otherKey' => 'id'
        ],
        'treatment' => Treatment::class,
        'type' => [
            ParticipantType::class,
            'key' => 'type_id',
            'otherKey' => 'id'
        ],
    ];
}
