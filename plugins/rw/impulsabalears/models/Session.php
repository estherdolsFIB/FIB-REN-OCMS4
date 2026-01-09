<?php namespace Rw\Impulsabalears\Models;

use Carbon\Carbon;
use Model;
use System\Models\File;
use Rw\Impulsabalears\Models\NewInitiatives;

/**
 * Model
 */
class Session extends Model
{
    use \October\Rain\Database\Traits\Validation;

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'number',
        'goal',
        'main_aspects',
    ];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_sessions';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $belongsTo = [
        'serie' => [
            Serie::class,
            'key' => 'serie_id',
            'otherKey' => 'id'
        ],
        'initiative' => [
            StrategicInitiative::class,
            'key' => 'initiative_id',
            'otherKey' => 'id'
        ],
        'intervention' => [
            Intervention::class,
            'key' => 'intervention_id',
            'otherKey' => 'id'
        ],
         'newinitiative' => [
        NewInitiatives::class,
        'key' => 'newinitiative_id',
        'otherKey' => 'id',
    ],
    ];

    public $attachMany = [
        'files' => File::class,
    ];

    public function getGoalLabelAttribute()
    {
        return strip_tags($this->goal);
    }

    public function getInitiativeOptions()
    {
        return StrategicInitiative::all()->lists('name', 'id');
    }

    public function getInterventionOptions()
    {
        $id = (!is_null($this->initiative)) ? $this->initiative->id : -1;
        return Intervention::whereHas('initiatives', function ($query) use ($id) {
            $query->where('id', $id);
        })->get()
        ->lists('name', 'id');
    }
public function getNewinitiativesOptions()
{
    return NewInitiatives::all()->lists('name', 'id');
}
    /**
     * Scope a query to only include next session.
     */
    public function scopeProx($query)
    {
        $current_date = Carbon::now();
        $date = Carbon::parse($current_date)->format('Y-m-d');

        return $query->whereDate('date', '>=', $date);
    }

    public $attachOne = [
        'image' => 'System\Models\File',
    ];
}
