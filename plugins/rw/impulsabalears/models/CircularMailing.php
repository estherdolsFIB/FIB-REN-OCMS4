<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class CircularMailing extends Model
{
    use \October\Rain\Database\Traits\Validation;
    

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_circular_mailings';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
}
