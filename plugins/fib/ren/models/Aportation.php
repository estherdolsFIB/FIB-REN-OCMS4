<?php namespace fib\Ren\Models;

use Model;

class Aportation extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $implement = [
        'RainLab.Translate.Behaviors.TranslatableModel'
    ];

    public $timestamps = false;

    public $table = 'fib_ren_aportations';

    public $rules = [];

    public $translatable = [
        'name',
    ];

    public $belongsToMany = [
        'adds' => [
            Add::class,
            'table'    => 'fib_ren_adds_aportation_types',
            'key'      => 'aportation_id',
            'otherKey' => 'add_id',
        ],
    ];
}
