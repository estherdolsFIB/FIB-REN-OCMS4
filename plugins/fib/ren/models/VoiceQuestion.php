<?php namespace fib\Ren\Models;

use Model;

class VoiceQuestion extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'question',
        'response'
    ];

    public $table = 'fib_ren_voices_questions';

    public $rules = [
    ];

    public $fillable = [
        'voice_id',
        'question',
        'response',
        'number',
        'is_download'
    ];

    public $belongsTo = [
        'voice' => [
            Voice::class,
            'key' => 'voice_id',
            'otherKey' => 'id',
        ],
    ];
}