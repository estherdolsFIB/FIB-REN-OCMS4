<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class Doc extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\Sortable;
    use \October\Rain\Database\Traits\Nullable;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_docs';

    /**
     * @var array Validation rules
     */
    public $rules = [
        'title' => 'required|string',
    ];

    public $translatable = [
        'title',
    ];

    /**
     * @var array Nullable attributes.
     */
    protected $nullable = ['session_id', 'tab_id'];

    public function getSessionIdOptions($fields)
    {
        return DocSession::where('tab_id', $this->tab_id)->get()->lists('title', 'id');
    }

    public function getTabIdOptions($fields)
    {
        return DocTab::where('category_id', $this->category_id)->get()->lists('title', 'id');
    }

    public $attachOne = [
        'pdf_es' => 'System\Models\File',
        'pdf_ca' => 'System\Models\File',
    ];

    public $belongsTo = [
        'category' => DocCategory::class,
        'session' => DocSession::class,
        'tab' => DocTab::class,
    ];
}
