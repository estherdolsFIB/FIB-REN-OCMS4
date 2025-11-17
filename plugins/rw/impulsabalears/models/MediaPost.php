<?php namespace Rw\Impulsabalears\Models;

use Model;
use System\Models\File;

/**
 * Model
 */
class MediaPost extends Model
{
    use \October\Rain\Database\Traits\Validation;

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'title',
        'content',
    ];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_media_posts';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $attachOne = [
        'fileupload1' => File::class
    ];

    public $belongsTo = [
        'media' => [
            Media::class,
            'key' => 'media_id',
            'otherKey' => 'id'
        ],
        'classification' => [
            MediaClassification::class,
            'key' => 'classification_id',
            'otherKey' => 'id'
        ],
        'type' => [
            MediaType::class,
            'key' => 'type_id',
            'otherKey' => 'id'
        ],
    ];
}
