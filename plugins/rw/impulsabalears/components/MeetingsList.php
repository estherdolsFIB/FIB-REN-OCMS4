<?php namespace Rw\Impulsabalears\Components;

use Carbon\Carbon;
use Cms\Classes\ComponentBase;
use Illuminate\Support\Facades\DB;
use Rw\Impulsabalears\Models\Meeting;

/**
 * MeetingsList Component
 */
class MeetingsList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'meetingsList Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $meetings = Meeting::where('date', '<', Carbon::now()->format('Y-m-d'))->where('is_list', 1)->orderByDesc('date')->get();
        $years = Meeting::select(DB::raw('YEAR(date) as year'))->where('date', '<', Carbon::now()->format('Y-m-d'))->where('is_list', 1)->distinct()->orderByDesc('year')->get()->pluck('year');

        $this->page['meetings'] = $meetings;
        $this->page['years'] = $years;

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
