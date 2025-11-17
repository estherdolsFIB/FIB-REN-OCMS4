<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class Intervention extends Model //actuación
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;
    use \Rw\Utils\Classes\Traits\SortableRelations;

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'name',
        'description',
    ];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_interventions';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $belongsToMany = [
        'initiatives' => [
            StrategicInitiative::class,
            'table'    => 'rw_impulsabalears_init_interventions',
            'key'      => 'interv_id',
            'otherKey' => 'init_id'
        ],
        'featured_initiatives' => [
            StrategicInitiative::class,
            'table'    => 'rw_impulsabalears_init_inter_featured',
            'key'      => 'interv_id',
            'otherKey' => 'init_id'
        ],
        'questions' => [
            Question::class,
            'table'    => 'rw_impulsabalears_inter_qns',
            'key'      => 'intervention_id',
            'otherKey' => 'question_id',
            'pivot'    => ['pivot_sort_order'],
            'order' => 'pivot_sort_order',
        ],
    ];

    public $pivotSortableRelations = [
        'questions' => 'pivot_sort_order'
    ];

}
