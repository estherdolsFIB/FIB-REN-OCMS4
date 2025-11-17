<?php namespace Rw\Impulsabalears\Models;

use Carbon\Carbon;
use Model;
use System\Models\File;

/**
 * Model
 */
class InterventionEvent extends Model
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
    public $table = 'rw_impulsabalears_intervention_events';

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'name',
        'location',
        'context_of',
        'organizers',
    ];

    /**
     * @var array Validation rules
     */
    public $rules = [
        'name' => 'required',
        'date' => 'required',
    ];

    public $belongsTo = [
        'organizer' => [
            ImpulseCompany::class,
            'key' => 'organizer_id',
            'otherKey' => 'id'
        ],
    ];

    public $attachOne = [
        'image' => File::class,
        'programaPDF' => File::class,
    ];

    public $attachMany = [
        'images_past' => File::class,
        'files_past' => File::class,
    ];

     /**
     * Scope a query to only include next meetings.
     */
    public function scopeProx($query)
    {
        $current_date = Carbon::now();
        $date = Carbon::parse($current_date)->format('Y-m-d');

        return $query->whereDate('date', '>=', $date);
    }

    /**
     * Scope a query to only include past meetings.
     */
    public function scopePast($query)
    {
        $current_date = Carbon::now();
        $date = Carbon::parse($current_date)->addMonths(24)->format('Y-m-d');

        return $query->whereDate('date', '<', $date);
    }
}
