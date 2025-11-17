<?php namespace Rw\Impulsabalears\Models;

use Model;
use System\Models\File;

/**
 * Model
 */
class RencaseMail extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false; 


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_rencase_mails';

    /**
     * @var array Validation rules
     */
    public $rules = [
        'name'      => 'required',
        'surnames'      => 'required',
        'company'      => 'required',
        'position'      => 'required',
        'email'     => 'required|email',
        'message'   => 'required',
        'title'   => 'required'
    ];

    public $fillable = [
        'name',
        'surnames',
        'company',
        'position',
        'email',
        'message',
        'phone',
        'title',
    ];

    public $nullable = [
        'phone',
    ];

    public $attachOne = [
        'file' => File::class,
    ];
}
