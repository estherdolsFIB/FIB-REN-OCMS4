<?php namespace Rw\Impulsabalears\Models;

use Model;
use Rw\Impulsabalears\Models\ImpulseCompany;
use System\Models\File;

/**
 * Model
 */
class Testimony extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;
    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = [
        'position',
        'quote'
    ];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_testimonials';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $belongsTo = [
        'company' => [
            ImpulseCompany::class,
            'key' => 'company_id'
        ]
    ];

    public $attachOne = [
        'company_logo' => File::class,
    ];

    /**
     * Scope a query to only include slide testimonies.
     */
    public function scopeSlide($query)
    {
        return $query->where('is_slide', 1);
    }

    /**
     * Scope a query to only include NO slide testimonies.
     */
    public function scopeNoSlide($query)
    {
        return $query->where('is_slide', 0);
    }
}
