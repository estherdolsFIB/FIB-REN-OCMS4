<?php namespace Rw\Impulsabalears\Components;

use Carbon\Carbon;
use Cms\Classes\ComponentBase;
use Illuminate\Support\Facades\DB;
use Rw\Impulsabalears\Models\Dynamic;
use Rw\Impulsabalears\Models\ParticipantType;
use Rw\Impulsabalears\Models\Serie;
use Rw\Impulsabalears\Models\Session;

/**
 * AgoraList Component
 */
class AgoraList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'agoraList Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $series = Serie::where('dynamic_id', 2)->orderBy('number', 'desc')->get();
//        $sessions = Session::where('date', '<', Carbon::now()->format('Y-m-d'))->whereHas('serie', function ($query) {
//            $query->where('dynamic_id', 2);
//        })->orderBy('date', 'desc')->get();
        $years = Serie::select(DB::raw('YEAR(year) as year'))->where('year', '<', Carbon::now()->format('Y-m-d'))->distinct()->where('dynamic_id', 2)->orderByDesc('year')->get()->pluck('year');

        $participantTypeFour = ParticipantType::find(4)->name;
        $this->page['fourthType'] = $participantTypeFour;

//        $this->page['sessions'] = $sessions;
        $this->page['series'] = $series;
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
