<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class EspecializacionCountry extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;
    public $implement = ['@RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'desc',
        
    ];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_especializacion_countries';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
    public $hasMany = [
        // details_ie.nuts -> countries.nuts
        'detailsIE' => [EspecializacionDetailIE::class, 'key' => 'nuts', 'otherKey' => 'nuts'],
    ];
}
