<?php namespace fib\Ren\Models;

use Model;
use System\Models\File;

class RenCase extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $implement = [
        'RainLab.Translate.Behaviors.TranslatableModel'
    ];

    public $table = 'fib_ren_cases';

    public $rules = [];

    public $translatable = [
        'statement',
        'title',
        'phrase',
        'company_desc',
        'challenges',
        'solutions',
        'results',
    ];

    public $belongsTo = [
        'company' => [
            Company::class,
            'key' => 'company_id',
            'otherKey' => 'id'
        ]
    ];

    public $belongsToMany = [
        'apas' => [
            Apa::class,
            'table'    => 'fib_ren_apa_cases',
            'key'      => 'case_id',
            'otherKey' => 'apa_id',
            'pivot'    => ['pivot_sort_order'],
        ],
        'axes' => [
            Axis::class,
            'table'    => 'fib_ren_axis_cases',
            'key'      => 'case_id',
            'otherKey' => 'axis_id'
        ],
    ];

    public $attachOne = [
        'photo' => File::class,
        'fileupload1' => File::class,
        'fileupload2' => File::class,
        'fileupload3' => File::class,
        'fileupload4' => File::class,
    ];
}