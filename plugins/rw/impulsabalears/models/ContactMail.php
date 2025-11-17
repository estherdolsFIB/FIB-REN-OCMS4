<?php namespace Rw\Impulsabalears\Models;

use Model;
use System\Models\File;

/**
 * Model
 */
class ContactMail extends Model
{
    use \October\Rain\Database\Traits\Validation;

    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_contact_mails';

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
        'phone'   => 'required'
    ];

    public $fillable = [
        'name',
        'surnames',
        'company',
        'position',
        'email',
        'message',
        'phone',
    ];

    public $nullable = [
        'phone',
    ];

    public $attachOne = [
        'file' => File::class,
    ];

    public $belongsTo = [
        'subject' => [
            MailSubject::class,
            'key' => 'subject_id'],
    ];
}
