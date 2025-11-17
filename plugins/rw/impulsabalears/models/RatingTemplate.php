<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class RatingTemplate extends Model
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
    public $table = 'rw_impulsabalears_rating_templates';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $fillable = [
        'form_id',
        'name',
        'date',
        'user_id'
    ];
    public $belongsTo = [
        'ratingform' => [
            RatingForm::class,
            'key' => 'form_id',
            'otherKey' => 'id',
        ],
    ];
}
