<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class CIHRegistration extends Model
{
    use \October\Rain\Database\Traits\Validation;
    

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_cih_registrations';

    /**
     * @var array Validation rules
     */
    public $rules = [
        'complet_name'              => 'required',
        'educational_institution'   => 'required',
        'degree'                    => 'required',
        'course'                    => 'required',
        'email'                     => 'required|email',
        'phone'                     => 'required',
    ];

    public $fillable = [
        'complet_name',
        'educational_institution',
        'degree',
        'course',
        'email',
        'phone',
        'rrpp_contact',
        'complet_name2',
        'educational_institution2',
        'degree2',
        'course2',
        'complet_name3',
        'educational_institution3',
        'degree3',
        'course3',
        'complet_name4',
        'educational_institution4',
        'degree4',
        'course4',
        'complet_name5',
        'educational_institution5',
        'degree5',
        'course5',
    ];

    public $nullable = [
        'rrpp_contact',
        'complet_name2',
        'educational_institution2',
        'degree2',
        'course2',
        'complet_name3',
        'educational_institution3',
        'degree3',
        'course3',
        'complet_name4',
        'educational_institution4',
        'degree4',
        'course4',
        'complet_name5',
        'educational_institution5',
        'degree5',
        'course5',
    ];
}
