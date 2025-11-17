<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class RenaddMail extends Model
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
    public $table = 'rw_impulsabalears_renadd_mails';


    /**
     * @var array Validation rules
     */
    public $rules = [
        'name'      => 'required',
        'surnames'      => 'required',
        'company'      => 'required',
        'position'      => 'required',
        'email'     => 'required|email',
        'text_iniciatives'   => 'required',
        'text_participate'   => 'required',
        'text_interest'   => 'required'
    ];

    public $fillable = [
        'name',
        'surnames',
        'company',
        'position',
        'email',
        'text_iniciatives',
        'text_participate',
        'text_interest',
        'phone',
        'is_water',
        'is_energy',
        'is_food',
        'is_materials',
        'is_mobility',
        'is_territory_sea'
    ];

    public $nullable = [
        'phone',
        'is_water',
        'is_energy',
        'is_food',
        'is_materials',
        'is_mobility',
        'is_territory_sea'
    ];

}
