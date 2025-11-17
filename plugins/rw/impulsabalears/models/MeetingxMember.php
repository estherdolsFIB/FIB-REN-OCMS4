<?php namespace Rw\Impulsabalears\Models;

use Model;
use System\Models\File;

/**
 * Model
 */
class MeetingxMember extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'position',
        'company',
        'cv_content'
    ];
    public $sortable = ['order_column_name' => 'sort_order'];
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_meetingx_members';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $attachOne = [
        'memberPhoto' => File::class
    ];

    public function getReorderAttribute()
    {
        return $this->name . ' ' . $this->surname . ' - ' . $this->company . ' - ' . ($this->meeting==1 ? 'X Aniversari' : ($this->meeting==2 ? 'Meeting Sabadell' : ($this->meeting==3 ? 'Meeting Sabadell' : 'ICM 2025')));
    }
}
