<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class RatingCategory extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];
    
    public $translatable = [
        'name',
    ];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_rating_categories';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $hasMany = [
        'ratingResult' => [
            RatingResult::class,
            'key' => 'id',
            'otherKey' => 'category_id'
        ],
    ];
}
