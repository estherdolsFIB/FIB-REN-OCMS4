<?php namespace Rw\Impulsabalears\Models;

use Model;
use Rw\Impulsabalears\Models\NewInitiatives;

class CompanyClassification extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;

    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'period',
        'intervention_plan',
    ];

    public $table = 'rw_impulsabalears_company_class';

    public $rules = [
        'company_id' => 'required',
        'type_id'    => 'required',
    ];

    public $fillable = [
        'company_id',
        'type_id',
        'period',
        'intervention_plan',
        'meeting_id',
        'initiative_id',
        'intervention_id',
        'newinitiatives', // id de la nueva iniciativa
    ];

    public $nullable = [
        'period',
        'intervention_plan',
        'meeting_id',
        'initiative_id',
        'intervention_id',
        'newinitiatives',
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
        ],
     'newinitiative' => [
    NewInitiatives::class,
    'key' => 'newinitiatives',
    'otherKey' => 'id'
],
    ];

    public function getReorderAttribute()
    {
        return $this->type->name . ' - ' . $this->company->name;
    }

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
    public function setNewinitiativesAttribute($value)
    {
        $this->attributes['newinitiatives'] = ($value === '' || $value === false) ? null : $value;
    }
    public function getNewinitiativeNameAttribute()
    {
        if (!$this->newinitiatives) {
            return null;
        }

        $initiative = NewInitiatives::find($this->newinitiatives);

        return $initiative ? $initiative->name : null;
    }
}
