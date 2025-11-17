<?php namespace Rw\Impulsabalears\Models;

use Carbon\Carbon;
use Model;

/**
 * Model
 */
class PublicationTab extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;

    public $implement = [
        'RainLab.Translate.Behaviors.TranslatableModel',
    ];

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_publication_tabs';

    /**
     * @var array Validation rules
     */
    public $rules = [
        'name' => 'required|string',
//        'title' => 'required|string',
        'subtitle' => 'required|string',
        'text' => 'required',
    ];

    public $translatable = [
        'name',
        'title',
        'subtitle',
        'text',
        'footer',
    ];

    public $attachOne = [
        'pdf_es' => 'System\Models\File',
        'pdf_ca' => 'System\Models\File',
    ];

    public $belongsTo = [
        'publication' => Publication::class,
    ];

    public function scopePublished($query)
    {
        return $query->whereNull('date')->orWhere('date', '<=', Carbon::today());
    }
}
