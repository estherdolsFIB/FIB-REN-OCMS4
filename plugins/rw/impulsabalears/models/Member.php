<?php namespace Rw\Impulsabalears\Models;

use Model;
use Rw\Impulsabalears\Models\Governance;
use Rw\Impulsabalears\Models\Treatment;
use Rw\Impulsabalears\Models\Curriculum;
use Rw\Impulsabalears\Models\Role;

/**
 * Model
 */
class Member extends Model
{
    use \October\Rain\Database\Traits\Validation;

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = ['position'];


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_members';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $belongsTo = [
        'treatment' => Treatment::class,
        'role' => Role::class,
        'company' => [
            ImpulseCompany::class,
            'key' => 'company_id',
            'otherKey' => 'id'
        ],
        'gcompany' => [
            GovernanceCompany::class,
            'table'    => 'rw_impulsabalears_govcomp_members',
            'key' => 'gcompany_id',
            'otherKey' => 'member_id'
        ],
    ];

    public $belongsToMany = [
        'governances' => [
            Governance::class,
            'table'    => 'rw_impulsabalears_gov_members',
            'key'      => 'member_id',
            'otherKey' => 'governance_id'
        ],
        'functions' => [
            UsFunction::class,
            'table'    => 'rw_impulsabalears_func_members',
            'key'      => 'member_id',
            'otherKey' => 'function_id'
        ]
    ];


    public $hasOne = [
        'curriculum' => Curriculum::class,
    ];

    public $attachOne = [
        'profile' => 'System\Models\File'
    ];

}
