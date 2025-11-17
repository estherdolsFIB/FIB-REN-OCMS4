<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\Dynamic;
use Rw\Impulsabalears\Models\Session;

/**
 * DynamicsActivities Component
 */
class DynamicsActivities extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'dynamicsActivities Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $dynamics = Dynamic::get();

        $is_next = [
            1 => true,
            2 => true
        ];

        $strategicunit = Session::whereHas('serie', function ($query) {
            $query->where('dynamic_id', 1);
        })->prox()
        ->first();
        if (is_null($strategicunit)) {
            $strategicunit = Session::whereHas('serie', function ($query) {
                $query->where('dynamic_id', 1);
            })->orderBy('date', 'desc')
            ->first();
            $is_next[1] = false;
        }

        $agora = Session::whereHas('serie', function ($query) {
            $query->where('dynamic_id', 2);
        })->prox()
        ->first();
        if (is_null($agora)) {
            $agora = Session::whereHas('serie', function ($query) {
                $query->where('dynamic_id', 2);
            })->orderBy('date', 'desc')
            ->first();
            $is_next[2] = false;
        }

        $sessions = [
            1 => $strategicunit,
            2 => $agora,
        ];

        // dd($is_next);
        $this->page['dynamics'] = $dynamics;
        $this->page['sessions'] = $sessions;
        $this->page['is_next'] = $is_next;

        $weekDays = array(
            "es" => array("Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo"),
            "ca" => array("Dilluns", "Dimarts", "Dimecres", "Dijous", "Divendres", "Dissabte", "Diumenge")
        );
        $months = array(
            "es" => array("de enero", "de febrero", "de marzo", "de abril", "de mayo", "de junio", "de julio", "de agosto", "de septiembre", "de octubre", "de noviembre", "de diciembre"),
            "ca" => array("de gener", "de febrer", "de març", "d'abril", "de maig", "de juny", "de juliol", "d'agost", "de setembre", "d'octubre", "de novembre", "de desembre")
        );

        $this->page['weekDays'] = $weekDays;
        $this->page['months'] = $months;
    }

}
