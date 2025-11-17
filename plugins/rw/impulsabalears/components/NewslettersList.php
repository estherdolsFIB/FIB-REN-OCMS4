<?php namespace Rw\Impulsabalears\Components;

use Carbon\Carbon;
use Cms\Classes\ComponentBase;
use Illuminate\Support\Facades\DB;
use Rw\Impulsabalears\Models\Meeting;
use Rw\Impulsabalears\Models\Newsletter;

/**
 * NewslettersList Component
 */
class NewslettersList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'newslettersList Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $newsletters = Newsletter::orderBy('published_at', 'desc')->get();

        $this->page['newsletters'] = $newsletters;

        $years = Newsletter::select(DB::raw('YEAR(published_at) as year'))->orderBy('published_at', 'desc')->where('published_at', '<', Carbon::now()->format('Y-m-d'))->groupBy('published_at')->orderByDesc('year')->get()->pluck('year');

        $nYears = [];

        foreach ($years as $year) {
            if (!in_array($year, $nYears)) {
                array_push($nYears, $year);
            }
        }

        $this->page['years'] = $nYears;

        $weekDays = array(
            "es" => array("Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo"),
            "ca" => array("Dilluns", "Dimarts", "Dimecres", "Dijous", "Divendres", "Dissabte", "Diumenge")
        );
        $months = array(
            "es" => array("Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"),
            "ca" => array("Gener", "Febrer", "Març", "Abril", "Maig", "Juny", "Juliol", "Agost", "Setembre", "Octubre", "Novembre", "Desembre")
        );

        $this->page['weekDays'] = $weekDays;
        $this->page['months'] = $months;
    }
}
