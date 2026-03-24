<?php namespace fib\Ren\Models;

use Model;

class Axis extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $implement = [
        'RainLab.Translate.Behaviors.TranslatableModel'
    ];

    public $timestamps = false;

    public $table = 'fib_ren_axes';

    public $rules = [];

    public $translatable = [
        'description',
    ];

    public $belongsToMany = [
        'cases' => [
            RenCase::class,
            'table'    => 'fib_ren_axis_cases',
            'key'      => 'axis_id',
            'otherKey' => 'case_id'
        ],
    ];
}