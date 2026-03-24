<?php namespace fib\Ren\Models;

use Model;
use System\Models\File;

class Apa extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $implement = [
        'RainLab.Translate.Behaviors.TranslatableModel'
    ];

    public $timestamps = false;

    public $table = 'fib_ren_apas';

    public $rules = [];

    public $translatable = [
        'description',
    ];

    public $attachOne = [
        'icon' => File::class,
    ];

    public $belongsToMany = [
        'cases' => [
            RenCase::class,
            'table'    => 'fib_ren_apa_cases',
            'key'      => 'apa_id',
            'otherKey' => 'case_id',
            'pivot'    => ['pivot_sort_order'],
        ],
    ];
}