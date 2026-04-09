<?php namespace fib\Ren\Models;

use Model;

class Add extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $table = 'fib_ren_adds';

    public $rules = [
        'name'    => 'required',
        'surname' => 'required',
        'email'   => 'required|email',
    ];

    public $belongsTo = [
        'actor' => [Actor::class, 'key' => 'actor_id'],
    ];

    public $belongsToMany = [
        'apas' => [
            Apa::class,
            'table'    => 'fib_ren_adds_apas',
            'key'      => 'add_id',
            'otherKey' => 'apa_id',
        ],
        'axes' => [
            Axis::class,
            'table'    => 'fib_ren_adds_axes',
            'key'      => 'add_id',
            'otherKey' => 'axe_id',
        ],
        'contributions' => [
            Contribution::class,
            'table'    => 'fib_ren_adds_contribution_types',
            'key'      => 'add_id',
            'otherKey' => 'contribution_id',
        ],
        'aportations' => [
            Aportation::class,
            'table'    => 'fib_ren_adds_aportation_types',
            'key'      => 'add_id',
            'otherKey' => 'aportation_id',
        ],
    ];
}
