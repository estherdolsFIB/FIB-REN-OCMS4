<?php namespace Rw\Impulsabalears\Models;

use Model;
use System\Models\File;

/**
 * Model
 */
class CIHPhoto extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'title'
    ];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_cih_photos';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $belongsTo = [
        'hackathon' => [
            CIHHackathon::class,
            'key' => 'hackathon_id', // La clave foránea en CIHChallenge
            'otherKey' => 'id', // La clave primaria en CIHHackathon
        ]
    ];

    public $attachOne = [
        'photo' => File::class
    ];
}
