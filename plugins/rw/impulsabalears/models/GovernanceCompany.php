<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class GovernanceCompany extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;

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
    public $table = 'rw_impulsabalears_gov_companies';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public function getReorderAttribute()
    {
        return ($this->company ? $this->company->name : 'Sin empresa') . ' - ' . ($this->role ? $this->role->name : 'Sin rol');
    }

    public $belongsTo = [
        'role' => Role::class,
        'company' => [
            ImpulseCompany::class,
            'key' => 'company_id',
            'otherKey' => 'id'
        ],
        'governance' => [
            Governance::class,
            'key' => 'governance_id',
            'otherKey' => 'id'
        ],
    ];

    public $belongsToMany = [
        'members' => [
            Member::class,
            'table'    => 'rw_impulsabalears_govcomp_members',
            'key'      => 'gcompany_id',
            'otherKey' => 'member_id'
        ],
    ];
}
