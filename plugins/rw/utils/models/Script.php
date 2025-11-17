<?php namespace RW\Utils\Models;

use Model;

/**
 * Model
 */
class Script extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $implement = ['RW.Utils.Behaviors.ActivatableModel'];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_utils_scripts';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
}
