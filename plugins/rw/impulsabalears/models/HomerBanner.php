<?php namespace Rw\Impulsabalears\Models;

use Model;
use October\Rain\Database\Traits\Sortable;
use October\Rain\Database\Traits\Validation;

/**
 * Model
 */
class HomerBanner extends Model
{
    use Validation;
    use Sortable;

    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = ['title'];

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_home_banners';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $attachOne = [
        'banner' => 'System\Models\File'
    ];

    public function getImageAttribute()
    {
        if (empty($this->banner)) {
            return $this->title;
        }
        return '<img class="img-circle" style="height:50px;width: 50px;margin-right: 1em;" src="' . $this->banner->getThumb(10, 2, 'crop') . '">' . $this->title;
    }

    /**
     * Scope a query to only include active banners.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }
}
