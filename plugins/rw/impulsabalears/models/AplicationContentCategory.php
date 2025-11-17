<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class AplicationContentCategory extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_app_content_categories';

    /**
     * @var array Validation rules
     */
    public $rules = [
        'title' => 'required|string',
    ];

    public $translatable = [
        'title',
    ];

    public $belongsTo = [
        'aplication' => Aplication::class,
    ];

    public $hasMany = [
        'contents' => [
            AplicationContent::class,
            'key' => 'category_id',
            'otherKey' => 'id'
        ],
    ];
}
