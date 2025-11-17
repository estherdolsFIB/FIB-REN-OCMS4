<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class EsgSubtopic extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'subtopic_title',
        'subtopic_desc',
        'balears_text',
        'font'
    ];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_esg_subtopics';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $hasMany = [
        'indicadors' => [
            EsgIndicator::class,
            'key' => 'subtopic_id', // La clave foránea en EsgSubtopic
        ],
    ];

    public $belongsTo = [
        'topic' => [
            EsgTopic::class,
            'key' => 'topic_id', // La clave foránea en EsgSubtopic
            'otherKey' => 'id', // La clave primaria en EsgTopic
        ],
    ];
}
