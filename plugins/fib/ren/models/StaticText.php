<?php namespace fib\Ren\Models;

use Model;

/**
 * Model
 */
class StaticText extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = ['content'];

    /**
     * @var string table in the database used by the model.
     */
    public $table = 'fib_ren_static_texts';

    /**
     * @var array rules for validation.
     */
    
    public $rules = [
        'key'      => 'required',
        'content'  => 'required',
    ];

    public $fillable = [
        'key',
        'content',
    ];

}
