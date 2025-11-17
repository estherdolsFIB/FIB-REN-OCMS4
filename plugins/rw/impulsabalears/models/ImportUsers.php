<?php namespace Rw\Impulsabalears\Models;

use Model;
use RainLab\User\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use \October\Rain\Database\Traits\Hashable;
use RainLab\User\Models\UserGroup;

/**
 * Model
 */

class ImportUsers extends \Backend\Models\ImportModel
{
    /**
     * @var array The rules to be applied to the data.
     */
    public $rules = [];

    public function __construct()
    {
        parent::__construct();
    }

    public function importData($results, $sessionKey = null)
    {
        foreach ($results as $row => $data) {
            $data['username'] = $data['email'];

            if (empty($data['password_confirmation'])) {
                $data['password_confirmation'] = $data['password'];
            }

            if (empty($data['is_activated'])) {
                $data['is_activated'] = 1;
            } else {
                $data['is_activated'] == 0 ? $data['is_activated'] = 1 : $data['is_activated'] = 0;
            }

            //tags default
            if (empty($data['is_events'])) {
                $data['is_events'] = 0;
            }
            if (empty($data['is_position'])) {
                $data['is_position'] = 0;
            }
            if (empty($data['is_specialisation'])) {
                $data['is_specialisation'] = 0;
            }
            if (empty($data['is_dynamics'])) {
                $data['is_dynamics'] = 0;
            }
            if (empty($data['is_exporter'])) {
                $data['is_exporter'] = 0;
            }
            if (empty($data['is_activation'])) {
                $data['is_activation'] = 0;
            }

            try {
                $exist = User::whereHas('profile', function ($query) use ($data) {
                    $query->where('joomla_id', $data['joomla_id']);
                })->first();
                $userEmail = User::where('email', $data['email'])->first();
                $groups = [];
                if (!empty($data['group'])) {
                    $groups = json_decode($data['group']);
                };
                for ($i = 0; $i <= 10; $i++) {
                    if (isset($data['group' . $i]) && $data['group' . $i]) {
                        $groups = array_merge($groups, json_decode($data['group' . $i]));
                    }
                }
                $groups = array_unique($groups);

                if (!$exist && !$userEmail) {
                    $user = new User;
                    $user->fill($data);
                    $user->save();
                    $profile = Profile::getFromUser($user);
                    $profile->update($data);
                    $user->save();
                    if ($data['is_activated']) {
                        $user->attemptActivation($user->activation_code);
                    }
                    $this->addGroups($user, $groups);
                    if ($data['groups']) {
                        $this->syncGroups($user, $data['groups']);
                    }
                } elseif (!$exist && $userEmail) {
                    $data['is_activated'] = $userEmail->is_activated;
                    $profile = Profile::getFromUser($userEmail);
                    $profile->update($data);
                    $userEmail->update($data);
                    $this->addGroups($userEmail, $groups);
                    if ($data['groups']) {
                        $this->syncGroups($userEmail, $data['groups']);
                    }
                } else {
                    $data['is_activated'] = $exist->is_activated;
                    $profile = Profile::getFromUser($exist);
                    $profile->update($data);
                    $exist->update($data);
                    $this->addGroups($exist, $groups);
                    if ($data['groups']) {
                        $this->syncGroups($exist, $data['groups']);
                    }
                }

                $this->logUpdated();
            }
            catch (\Exception $ex) {
                Log::error( ' error ' .$ex->getMessage());
                $this->logError($row, $ex->getMessage());
            }
        }
    }

    private function addGroups(User $user, $userGroups)
    {
        $groups = UserGroup::all();

        foreach ($userGroups as $userGroup) {
            $group = UserGroup::where('name', $userGroup)->first();
            if ($userGroup == 'Customer Group (Example)') {
                $group = UserGroup::where('code', 'empleado-patrono')->first();
            } elseif ($userGroup == 'Patró avançat') {
                $group = UserGroup::where('code', 'patronos')->first();
            }

            if ($group && !in_array($group->id, $user->groups->pluck('id')->toArray())) {
                $user->groups()->add($group);
            }
        }
    }

    private function syncGroups(User $user, $userGroups)
    {
        $groups = UserGroup::all();

        $user->groups()->sync(json_decode($userGroups));
    }
}
