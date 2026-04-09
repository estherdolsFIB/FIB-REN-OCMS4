<?php namespace fib\Ren\Models;

use Model;

class Actor extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $implement = [
        'RainLab.Translate.Behaviors.TranslatableModel'
    ];

    public $timestamps = false;

    public $table = 'fib_ren_actors';

    public $rules = [];

    public $translatable = [
        'name',
    ];

    public $hasMany = [
        'adds' => [Add::class, 'key' => 'actor_id'],
    ];
}
