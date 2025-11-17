<?php namespace Rw\Impulsabalears\Models;

use Model;
use Rw\Impulsabalears\Models\Member;

/**
 * Model
 */
class Governance extends Model
{
    use \October\Rain\Database\Traits\Validation;

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;
    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'name',
        'description',
    ];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_governances';

    /**
     * @var array Validation rules
     */
    public $rules = [
        'name' => 'required',
    ];

    public $fillable = [
        'name',
        'description',
    ];

    public $nullable = [
        'description',
    ];
}
