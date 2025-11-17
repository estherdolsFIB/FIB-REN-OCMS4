<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class CorporativeColor extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_corporative_colors';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
}
