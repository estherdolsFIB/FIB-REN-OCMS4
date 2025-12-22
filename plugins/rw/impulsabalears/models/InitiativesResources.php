<?php namespace Rw\Impulsabalears\Models;

use Model;
use Rw\Impulsabalears\Models\InitiativesVerticals;

class InitiativesResources extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;

    public $sortable = ['sort_order'];
    public $timestamps = false;

    public $implement = ['@RainLab.Translate.Behaviors.TranslatableModel'];
    public $translatable = [
    'title',
    'desc',
    'image_title',
    'url',
];

    public $table = 'rw_impulsabalears_initiatives_resources';

    public $rules = [];

    /**  RELACIÓN FILEUPLOAD */
    public $attachOne = [
        'image' => 'System\Models\File'
    ];

    protected $fillable = [
        'title',
        'type',
        'desc',
        'image_title',
        'url',
        'featured',
    ];

    public $belongsTo = [
        'vertical' => [
            InitiativesVerticals::class,
            'key' => 'vertical_id'
        ]
    ];

    public function getNameAttribute()
    {
        return $this->title;
    }
}
