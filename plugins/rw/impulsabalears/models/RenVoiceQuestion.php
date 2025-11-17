<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class RenVoiceQuestion extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = ['question', 'response'];
    

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_ren_voices_questions';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $fillable = [
        'voice_id',
        'question',
        'response',
        'number',
    ];

    public $belongsTo = [
        'voice' => [
            RenVoice::class,
            'key' => 'voice_id',
            'otherKey' => 'id',
        ],
    ];
}
