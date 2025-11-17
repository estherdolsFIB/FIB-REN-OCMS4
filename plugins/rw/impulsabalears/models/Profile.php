<?php namespace Rw\Impulsabalears\Models;

use Model;
use RainLab\User\Models\User;

/**
 * Model
 */
class Profile extends Model
{
    use \October\Rain\Database\Traits\Validation;

    /*
     * Disable timestamps by default.
     * Remove this line if timestamps are defined in the database table.
     */
    public $timestamps = false;


    /**
     * @var string The database table used by the model.
     */
    public $table = 'rw_impulsabalears_profiles';

    /**
     * @var array Validation rules
     */
    public $rules = [
    ];

    public $fillable = [
        'company',
        'position',
        'phone',
        'is_newsletter',
        'is_accepted',
        'is_position',
        'is_specialisation',
        'is_dynamics',
        'is_exporter',
        'is_activation',
        'is_events',
        'joomla_id',
    ];

    public $belongsTo = [
        'user' => User::class
    ];

    public static function getFromUser($user)
    {
        if ($user->profile) {
            return $user->profile;
        }

        $profile = new static;
        $profile->user = $user;
        $profile->fill([
            'company' => '',
            'position' => '',
            'phone' => '',
            'is_newsletter' => false,
            'is_accepted' => false,
            'is_position' => false,
            'is_specialisation' => false,
            'is_dynamics' => false,
            'is_exporter' => false,
            'is_activation' => false,
            'is_events' => false,
        ]);
        $profile->save();

        $user->profile = $profile;

        return $profile;
    }
}
