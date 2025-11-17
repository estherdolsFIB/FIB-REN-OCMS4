<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class DocSession extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_doc_sessions';

    /**
     * @var array Validation rules
     */
    public $rules = [
        'title' => 'required|string',
//        'date' => 'required|string',
    ];

    public $translatable = [
        'title',
        'date',
    ];

    public $belongsTo = [
        'tab' => DocTab::class,
    ];

    public $hasMany = [
        'docs' => [
            Doc::class,
            'key' => 'session_id',
            'otherKey' => 'id'
        ],
    ];

    public function getCategoryTitleAttribute()
    {
        if ($this->tab) {
            return $this->tab->title . ' - ' . title_case($this->tab->category->title);
        }
        return '-';
    }

    public function getTabIdOptions($fields)
    {
        return DocTab::get()->lists('category_title', 'id');
    }
}
