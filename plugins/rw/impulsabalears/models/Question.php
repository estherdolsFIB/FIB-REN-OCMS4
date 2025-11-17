<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class Question extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'question',
        'answer',
        'link',
    ];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_questions';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $belongsToMany = [
        'interventions' => [
            Intervention::class,
            'table'    => 'rw_impulsabalears_inter_qns',
            'key'      => 'question_id',
            'otherKey' => 'intervention_id'
        ],
        'initiatives' => [
            StrategicInitiative::class,
            'table'    => 'rw_impulsabalears_init_qns',
            'key'      => 'question_id',
            'otherKey' => 'initiative_id'
        ],
    ];
}
