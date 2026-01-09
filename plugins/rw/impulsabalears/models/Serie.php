<?php namespace Rw\Impulsabalears\Models;

use Model;
use Rw\Impulsabalears\Models\NewInitiatives;
/**
 * Model
 */
class Serie extends Model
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
    public $table = 'rw_impulsabalears_series';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $belongsTo = [
        'dynamic' => [
            Dynamic::class,
            'key' => 'dynamic_id',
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
        \Rw\Impulsabalears\Models\NewInitiatives::class, 
        'key' => 'newinitiative_id',
        'otherKey' => 'id',
    ],
    ];

    public $hasMany = [
        'participants' => [
            Participant::class,
            'key' => 'serie_id',
            'otherKey' => 'id'
        ],
        'sessions' => [
            Session::class,
            'key' => 'serie_id',
            'otherKey' => 'id',
            'order' => 'number'
        ],
    ];

    public function getInitiativeOptions()
    {
        return StrategicInitiative::all()->lists('name', 'id');
    }
public function getNewinitiativesOptions()
{
    return NewInitiatives::all()->lists('name', 'id');
}
    public function getInterventionOptions()
    {
        $id = (!is_null($this->initiative)) ? $this->initiative->id : -1;
        return Intervention::whereHas('initiatives', function ($query) use ($id) {
            $query->where('id', $id);
        })->get()
            ->lists('name', 'id');
    }
}
