<?php namespace RW\Headers\Models;

use Model;

/**
 * Model
 */
class Slide extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;

    use \RW\Utils\Classes\Traits\TranslatableRelation;


    public $implement = ['@RainLab.Translate.Behaviors.TranslatableModel'];
    public $translatable = [
        'title',
        'description',
    ];

    protected $dates = ['deleted_at'];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_headers_slides';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $attachOne = [
        'image' => [ 'System\Models\File', 'delete' => true]
    ];

    public $belongsToMany = [
        'slider' => [
            'Rw\Headers\Models\Slider',
            'table' => 'rw_headers_slide_slider',
            'key' => 'slide_id',
            'otherKey' => 'slider_id',
            'pivot' => ['relation_sort_order']
        ]
    ];
}
