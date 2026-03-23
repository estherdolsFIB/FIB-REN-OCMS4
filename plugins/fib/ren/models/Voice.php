<?php namespace Fib\Ren\Models;

use Model;
use System\Models\File;

class Voice extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;

    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'title',
        'quote',
        'intro_voice',
        'intro_questions',
        'position',
        'read_time'
    ];

    public $table = 'fib_ren_voices';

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
        'position',
        'slug',
        'top3',
        'is_soon',
        'read_time'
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
            Company::class,
            'key' => 'company_id',
            'otherKey' => 'id'
        ]
    ];

    public $hasMany = [
        'questions' => [
            VoiceQuestion::class,
            'key' => 'voice_id',
            'otherKey' => 'id',
            'order' => 'number asc',
        ],
    ];
}