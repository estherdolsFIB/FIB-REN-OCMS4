<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class Initiative extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;
    use \October\Rain\Database\Traits\SoftDelete;

    protected $dates = ['deleted_at'];

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'name',
        'quote',
    ];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_initiatives';

    /**
     * @var array Validation rules
     */
    public $rules = [
        'name'      => 'required',
        'quote'      => 'required',
    ];

    public $fillable = [
        'name',
        'quote',
    ];

    public $belongsTo = [
        'initiative' => [
            StrategicInitiative::class,
            'key' => 'initiative_id',
            'otherKey' => 'id'
        ],
    ];
}
