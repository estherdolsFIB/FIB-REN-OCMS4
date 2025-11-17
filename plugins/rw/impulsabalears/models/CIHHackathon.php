<?php namespace Rw\Impulsabalears\Models;

use Model;
use System\Models\File;

/**
 * Model
 */
class CIHHackathon extends Model
{
    use \October\Rain\Database\Traits\Validation;
    
    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = true;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'title','edition', 'date','description', 'location','students_num', 'challenges_num', 'competition_time','awards', 'challenges_introduction'
    ];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_cih_hackathons';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];
    
    public $sortable = ['order_column_name' => 'sort_order'];

    public $hasMany = [
        'challenges' => [
            CIHChallenge::class,
            'key' => 'hackathon_id', // La clave foránea en CIHChallenge
        ],
        'companies' => [
            CIHCompany::class,
            'key' => 'hackathon_id', // La clave foránea en CIHChallenge
        ],
        'photos' => [
            CIHPhoto::class,
            'key' => 'hackathon_id', // La clave foránea en CIHChallenge
        ],
    ];

    public $attachOne = [
        'photoHeader' => File::class,
        'photoMiniatura' => File::class
    ];

    public function getReorderAttribute()
    {
        return $this->id . ' - ' . $this->title;
    }
}
