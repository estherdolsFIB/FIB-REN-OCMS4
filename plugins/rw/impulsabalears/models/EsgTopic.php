<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class EsgTopic extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'dimension_desc','topic_title',
    ];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_esg_topics';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
    
    public $hasMany = [
        'subtopics' => [
            EsgSubtopic::class,
            'key' => 'topic_id', // La clave foránea en EsgSubtopic
        ],
    ];
}
