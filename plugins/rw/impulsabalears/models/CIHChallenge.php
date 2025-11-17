<?php namespace Rw\Impulsabalears\Models;

use Model;
use System\Models\File;

/**
 * Model
 */
class CIHChallenge extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = true;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'description','solution', 'date', 'location'
    ];
    

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_cih_challenges';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
    
    public $sortable = ['order_column_name' => 'sort_order'];

    public $belongsTo = [
        'hackathon' => [
            CIHHackathon::class,
            'key' => 'hackathon_id', // La clave foránea en CIHChallenge
            'otherKey' => 'id', // La clave primaria en CIHHackathon
        ],
        'company' => [
            ImpulseCompany::class,
            'key' => 'company_id',
            'otherKey' => 'id'
        ]
    ];

    public $attachOne = [
        'photo' => File::class
    ];

    public function getReorderAttribute()
    {
        return $this->num . ' - ' . $this->company.name . ' - ' . $this.hackathon.title;
    }

}
