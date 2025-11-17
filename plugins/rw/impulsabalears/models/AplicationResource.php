<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class AplicationResource extends Model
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
    public $table = 'rw_impulsabalears_aplication_resources';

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
    protected $nullable = [
        'aplication_id',
        'focus_id',
    ];

    public function getAplicationIdOptions($fields)
    {
        return Aplication::get()->lists('title', 'id');
    }

    public function getFocusIdOptions($fields)
    {
        return FocusApp::get()->lists('title', 'id');
    }

    public $attachOne = [
        'pdf_es' => 'System\Models\File',
        'pdf_ca' => 'System\Models\File'
    ];

    public $belongsTo = [
        'aplication' => Aplication::class,
        'focus' => [
            FocusApp::class,
            'key' => 'focus_id',
            'otherKey' => 'id',
        ],
    ];
}
