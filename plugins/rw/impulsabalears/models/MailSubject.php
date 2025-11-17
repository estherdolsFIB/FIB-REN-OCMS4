<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class MailSubject extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;
    use \October\Rain\Database\Traits\SoftDelete;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    protected $dates = ['deleted_at'];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_mail_subjects';

    public $translatable = ['name'];

    /**
     * @var array Validation rules
     */
    public $rules = [
        'name'  =>  'required',
    ];

    public $fillable = [
        'name',
    ];
}
