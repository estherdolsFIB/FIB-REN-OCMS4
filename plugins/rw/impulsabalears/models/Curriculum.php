<?php namespace Rw\Impulsabalears\Models;

use Model;
use Rw\Impulsabalears\Models\Member;
use System\Models\File;

/**
 * Model
 */
class Curriculum extends Model
{
    use \October\Rain\Database\Traits\Validation;

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'content',
        'introduction',
    ];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_curriculums';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $belongsTo = [
        'member' => Member::class,
    ];

//    public $attachOne = [
//        'pdf' => File::class,
//    ];
}
