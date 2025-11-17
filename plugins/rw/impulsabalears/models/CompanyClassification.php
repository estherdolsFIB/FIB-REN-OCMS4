<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class CompanyClassification extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'period',
        'intervention_plan',
    ];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_company_class';

    /**
     * @var array Validation rules
     */
    public $rules = [
        'company_id' => 'required',
        'type_id' => 'required',
    ];

    public $fillable = [
        'company_id',
        'type_id',
        'period',
        'intervention_plan',
        'meeting_id',
        'initiative_id',
        'intervention_id',
    ];

    public $nullable = [
        'period',
        'intervention_plan',
        'meeting_id',
        'initiative_id',
        'intervention_id',
    ];

    public $belongsTo = [
        'meeting' => [
            Meeting::class,
            'key' => 'meeting_id',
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
        'type' => [
            Type::class,
            'table'    => 'rw_impulsabalears_types',
            'key'      => 'type_id',
            'otherKey' => 'id'
        ],
        'company' => [
            ImpulseCompany::class,
            'key' => 'company_id',
            'otherKey' => 'id'
        ]
    ];

    public function getReorderAttribute()
    {
        return $this->type->name . ' - ' . $this->company->name;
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
}
