<?php namespace Rw\Impulsabalears\Models;

use Model;
use System\Models\File;

/**
 * Model
 */
class PDF extends Model
{
    use \October\Rain\Database\Traits\Validation;

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = ['name'];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_pdfs';

    /**
     * @var array Validation rules
     */
    public $rules = [
        'key' => 'required',
        'pdf' => 'required'
    ];

    public $fillable = [
        'key',
        'name'
    ];

    public $nullable = [
        'name'
    ];

    public $attachOne = [
        'pdf' => File::class,
    ];
}
