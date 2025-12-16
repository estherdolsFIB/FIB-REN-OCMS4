<?php namespace Rw\Impulsabalears\Models;

use Model;
use Rw\Impulsabalears\Models\InitiativesResources;
use Rw\Impulsabalears\Models\NewInitiatives;


class InitiativesVerticals extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;

public $sortable = ['sort_order'];

    public $timestamps = false;

    public $implement = ['@RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = ['name', 'description'];

    public $table = 'rw_impulsabalears_initiatives_verticals';

    public $rules = [];

    public $belongsTo = [
        'initiative' => [
            NewInitiatives::class,
            'key' => 'init_id'
        ]
    ];

    public $hasMany = [
        'resources' => [
            InitiativesResources::class,
            'key' => 'vertical_id'
        ]
    ];
}
