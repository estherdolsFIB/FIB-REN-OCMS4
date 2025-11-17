<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Illuminate\Support\Facades\DB;
use Rw\Impulsabalears\Models\Media;
use Rw\Impulsabalears\Models\MediaPost;

/**
 * MediosList Component
 */
class MediosList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'mediosList Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $years = MediaPost::select(DB::raw('YEAR(published_at) as year'))->orderByDesc('year')->distinct()->get()->pluck('year');
        $filterMedios = Media::get();
        $medios = MediaPost::orderBy('published_at', 'desc')->paginate(3);

        $weekDays = array(
            "es" => array("Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo"),
            "ca" => array("Dilluns", "Dimarts", "Dimecres", "Dijous", "Divendres", "Dissabte", "Diumenge")
        );
        $months = array(
            "es" => array("de enero", "de febrero", "de marzo", "de abril", "de mayo", "de junio", "de julio", "de agosto", "de septiembre", "de octubre", "de noviembre", "de diciembre"),
            "ca" => array("de gener", "de febrer", "de març", "d'abril", "de maig", "de juny", "de juliol", "d'agost", "de setembre", "d'octubre", "de novembre", "de desembre")
        );

        $this->page['years'] = $years;
        $this->page['medios'] = $medios;
        $this->page['filterMedios'] = $filterMedios;
        $this->page['weekDays'] = $weekDays;
        $this->page['months'] = $months;
    }
}
