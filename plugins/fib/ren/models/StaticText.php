<?php namespace fib\Ren\Models;

use Model;

/**
 * Model
 */
class StaticText extends Model
{
    use \October\Rain\Database\Traits\Validation;


    /**
     * @var string table in the database used by the model.
     */
    public $table = 'fib_ren_static_texts';

    /**
     * @var array rules for validation.
     */
    public $rules = [
    ];

}
