<?php namespace fib\Ren\Models;

use Model;

class Contribution extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $implement = [
        'RainLab.Translate.Behaviors.TranslatableModel'
    ];

    public $timestamps = false;

    public $table = 'fib_ren_contributions';

    public $rules = [];

    public $translatable = [
        'name',
    ];

    public $belongsToMany = [
        'adds' => [
            Add::class,
            'table'    => 'fib_ren_adds_contribution_types',
            'key'      => 'contribution_id',
            'otherKey' => 'add_id',
        ],
    ];
}
