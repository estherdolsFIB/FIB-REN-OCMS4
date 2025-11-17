<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class RatingResult extends Model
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
    public $table = 'rw_impulsabalears_rating_results';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $fillable = [
        'form_id',
        'user_id',
        'category_id',
        'island_id',
        'ratio_id',
        'measure_id',
        'year_1',
        'year_2',
        'year_3',
        'year_4',
        'year_5'
    ];

    public $nullable = [
        'year_1',
        'year_2',
        'year_3',
        'year_4',
        'year_5'
    ];

    public $belongsTo = [
        'ratingcategory' => [
            RatingCategory::class,
            'key' => 'category_id',
            'otherKey' => 'id'
        ],
        'ratingisland' => [
            RatingIsland::class,
            'key' => 'island_id',
            'otherKey' => 'id'
        ],
        'ratingunit' => [
            RatingUnit::class,
            'key' => 'unit_id',
            'otherKey' => 'id'
        ],
        'ratingmeasure' => [
            RatingMeasure::class,
            'key' => 'measure_id',
            'otherKey' => 'id'
        ],
    ];
}
