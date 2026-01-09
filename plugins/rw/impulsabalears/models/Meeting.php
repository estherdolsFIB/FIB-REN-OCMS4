<?php namespace Rw\Impulsabalears\Models;

use Carbon\Carbon;
use Model;
use System\Models\File;
use Rw\Impulsabalears\Models\NewInitiatives;

/**
 * Model
 */
class Meeting extends Model
{
    use \October\Rain\Database\Traits\Validation;

    /*
     * No timestamps
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'name',
        'location',
        'organizers',
        'page_url',
    ];

    /**
     * Tabla
     */
    public $table = 'rw_impulsabalears_meetings';

    public $rules = [];

    public $belongsTo = [
    'organizer' => [
        ImpulseCompany::class,
        'key'      => 'organizer_id',
        'otherKey' => 'id',
    ],
    'initiative' => [
        StrategicInitiative::class,
        'key'      => 'initiative_id',
        'otherKey' => 'id',
    ],
    'intervention' => [
        Intervention::class,
        'key'      => 'intervention_id',
        'otherKey' => 'id',
    ],
    'newinitiative' => [
    \Rw\Impulsabalears\Models\NewInitiatives::class,
    'key' => 'newinitiative_id',
    'otherKey' => 'id',
],
];

    public $attachOne = [
        'image'      => File::class,
        'invitation' => File::class,
    ];

    public $attachMany = [
        'images_past' => File::class,
        'files_past'  => File::class,
    ];

    public function getInitiativeOptions()
    {
        return StrategicInitiative::all()->lists('name', 'id');
    }

    public function getInterventionOptions()
    {
        $id = (!is_null($this->initiative)) ? $this->initiative->id : -1;

        return Intervention::whereHas('initiatives', function ($query) use ($id) {
            $query->where('id', $id);
        })->get()->lists('name', 'id');
    }

    /**
     * Opciones para el dropdown "newinitiatives"
     */
    public function getNewinitiativesOptions()
    {
        return NewInitiatives::all()->lists('name', 'id');
    }

    /**
     * Texto de iniciativa que queremos mostrar en el front
     * - Si hay nueva iniciativa => mostramos esa
     * - Si no hay nueva iniciativa => usamos la antigua (initiative)
     */
    public function getNewinitiativeNameAttribute()
{
    return $this->newinitiative
        ? $this->newinitiative->name
        : ($this->initiative ? $this->initiative->name : null);
}

    /**
     * Próximos meetings
     */
    public function scopeProx($query)
    {
        $date = Carbon::now()->format('Y-m-d');

        return $query->whereDate('date', '>=', $date);
    }

    /**
     * Meetings pasados
     */
    public function scopePast($query)
    {
        $date = Carbon::now()->addMonths(24)->format('Y-m-d');

        return $query->whereDate('date', '<', $date);
    }
}
