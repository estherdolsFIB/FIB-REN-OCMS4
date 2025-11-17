<?php namespace Rw\Impulsabalears\Models;

use Model;
use System\Models\File;

/**
 * Model
 */
class UsFunction extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \Rw\Utils\Classes\Traits\SortableRelations;
    use \October\Rain\Database\Traits\SortableRelation;

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;
    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];
    public $translatable = [
        'name',
        'description'
    ];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_functions';

    /**
     * @var array Validation rules
     */
    public $rules = [
        'name' => 'required',
    ];

    public $fillable = [
        'name',
        'description',
    ];

    public $nullable = [
        'description'
    ];

    public $attachOne = [
        'image_es' => File::class,
        'image_ca' => File::class
    ];

    public $belongsToMany = [
        'members' => [
            Member::class,
            'table'    => 'rw_impulsabalears_func_members',
            'key'      => 'function_id',
            'otherKey' => 'member_id',
            'pivot'    => ['pivot_sort_order'],
            'pivotSortable' => 'pivot_sort_order',
        ]
    ];

    public $pivotSortableRelations = [
        'members' => 'pivot_sort_order',
    ];
}
