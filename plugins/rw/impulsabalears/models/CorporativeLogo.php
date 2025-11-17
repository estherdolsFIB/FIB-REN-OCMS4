<?php namespace Rw\Impulsabalears\Models;

use Model;
use System\Models\File;

/**
 * Model
 */
class CorporativeLogo extends Model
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
    public $table = 'rw_impulsabalears_corporative_logos';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $attachOne = [
        'c_logo_png' => File::class,
        'c_logo_pdf' => File::class,
        'c_logo_ai' => File::class,
    ];
}
