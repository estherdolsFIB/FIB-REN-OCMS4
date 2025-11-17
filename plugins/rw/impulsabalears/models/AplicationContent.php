<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class AplicationContent extends Model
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
    public $table = 'rw_impulsabalears_aplication_contents';

    /**
     * @var array Validation rules
     */
    public $rules = [
        'title' => 'required|string',
    ];

    public $translatable = [
        'title',
        'description',
        'iframe'
    ];
    /**
     * @var array Nullable attributes.
     */
    protected $nullable = ['category_id'];

    public function getCategoryIdOptions($fields)
    {
        return AplicationContentCategory::where('aplication_id', $this->aplication_id)->get()->lists('title', 'id');
    }

    public $attachOne = [
        'icon' => 'System\Models\File',
    ];

    public $belongsTo = [
        'aplication' => Aplication::class,
        'category' => AplicationContentCategory::class,
    ];
}
