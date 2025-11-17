<?php namespace Rw\Impulsabalears\Models;

use Model;
use System\Models\File;



/**
 * Model
 */
class RenVoice extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = ['title', 'quote','intro_voice','intro_questions','position', 'read_time'];
    

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_ren_voices';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $fillable = [
        'voice',
        'title',
        'company_id',
        'url_video',
        'quote',
        'intro_voice',
        'intro_questions',
        'position'
    ];
    
    public $attachOne = [
        'pdf_es' => File::class,
        'pdf_ca' => File::class,
        'image_es' => File::class,
        'image_ca' => File::class,
        'header_image' => File::class,
        'header_ca_image' => File::class,
        'voice_foto' => File::class,
    ];

    public $belongsTo = [
        'company' => [
            ImpulseCompany::class,
            'key' => 'company_id',
            'otherKey' => 'id'
        ]
    ];

    public $hasMany = [
    'questions' => [
        RenVoiceQuestion::class,
        'key' => 'voice_id', 
        'otherKey' => 'id',   
        'order' => 'number asc',
    ],
];
}
