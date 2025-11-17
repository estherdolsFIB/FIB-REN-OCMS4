<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class CIHCompany extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = true;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'sponsor_type'
    ];
    

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_cih_companies';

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


    public function getReorderAttribute()
    {
        return $this->company.name . ' - ' . ($this->type==1 ? 'Innovation partner' : 'Sponsor');
    }
}
