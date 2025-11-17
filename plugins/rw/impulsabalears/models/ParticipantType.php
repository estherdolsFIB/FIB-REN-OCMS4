<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class ParticipantType extends Model
{
    use \October\Rain\Database\Traits\Validation;

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'name',
    ];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_participants_types';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $hasMany = [
        'participants' => [
            Participant::class,
            'key' => 'type_id',
            'otherKey' => 'id'
        ],
    ];
}
