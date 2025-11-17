<?php namespace Rw\Impulsabalears\Models;

use Model;

/**
 * Model
 */
class AlertSystem extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $implement = [
        'RainLab.Translate.Behaviors.TranslatableModel',
        'RW.Utils.Behaviors.SeoExtendableModel'
    ];

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;

    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_alert_systems';

    /**
     * @var array Validation rules
     */
    public $rules = [
        'alert_iframe' => 'required',
    ];

    public $translatable = [
        'text',
        'alert_iframe',
    ];

    public $belongsTo = [
        'aplication' => Aplication::class,
    ];
}
