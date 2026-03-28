<?php namespace fib\Ren\Models;

use Model;

/**
 * Model
 */
class GlossaryTerm extends Model
{
    use \October\Rain\Database\Traits\Validation;


    /**
     * @var string table in the database used by the model.
     */
    public $table = 'fib_ren_glossary_terms';

    /**
     * @var array rules for validation.
     */
    public $rules = [
    ];

}
