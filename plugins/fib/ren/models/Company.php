<?php namespace fib\Ren\Models;

use Model;
use System\Models\File;

/**
 * Model
 */
class Company extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $timestamps = false;

    /**
     * @var string table in the database used by the model.
     */
    public $table = 'fib_ren_companies';

    /**
     * @var array rules for validation.
     */
    public $rules = [
    ];

    public $fillable = [
        'name'
    ];

    public $attachOne = [
        'profile_logo' => File::class,
        'white_logo' => File::class,
    ];
}