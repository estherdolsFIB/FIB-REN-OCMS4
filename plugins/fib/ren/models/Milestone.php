<?php namespace Fib\Ren\Models;

use Model;
use System\Models\File;

class Milestone extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;

    public $implement = [
        'RainLab.Translate.Behaviors.TranslatableModel'
    ];

    public $table = 'fib_ren_milestones';

    const SORT_ORDER = 'order';

    public $translatable = [
        'title',
        'description',
    ];

    public $rules = [
    ];

    public $attachOne = [
        'photo' => File::class,
    ];

    public $fillable = [
        'date',
        'title',
        'description',
        'link',
        'active',
        'order',
    ];
}
