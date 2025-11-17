<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use FontLib\Table\Type\post;
use Illuminate\Support\Facades\DB;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\Media;
use Rw\Impulsabalears\Models\MediaPost;

/**
 * ArticlesList Component
 */
class ArticlesList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'ArticlesList Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $years = MediaPost::select(DB::raw('YEAR(published_at) as year'))->where('classification_id', 1)->orderByDesc('year')->distinct()->get()->pluck('year');
        $filterMedios = Media::whereHas('posts', function ($query) {
            $query->where('classification_id', 1);
        })->get();
        $medios = MediaPost::where('classification_id', 1)->orderBy('published_at', 'desc')->paginate(9);

        $weekDays = array(
            "es" => array("Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"),
            "ca" => array("Diumenge", "Dilluns", "Dimarts", "Dimecres", "Dijous", "Divendres", "Dissabte")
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

    public function onFilter() {
        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();


        $year = post('year');
        $word = post('word');
        $medio = post('medio');
        $page = post('page');

        $query = MediaPost::where('classification_id', 1);

        if ($year) {
            $query = $query->whereYear('published_at', $year);
        }

        if ($word) {
            $query = $query->where('title', 'LIKE', '%' . $word . '%');
        }

        if ($medio) {
            $query = $query->where('media_id', $medio);
        }

        $medios = $query->orderBy('published_at', 'desc')->paginate(9, $page);

        $weekDays = array(
            "es" => array("Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo"),
            "ca" => array("Dilluns", "Dimarts", "Dimecres", "Dijous", "Divendres", "Dissabte", "Diumenge")
        );
        $months = array(
            "es" => array("de enero", "de febrero", "de marzo", "de abril", "de mayo", "de junio", "de julio", "de agosto", "de septiembre", "de octubre", "de noviembre", "de diciembre"),
            "ca" => array("de gener", "de febrer", "de març", "d'abril", "de maig", "de juny", "de juliol", "d'agost", "de setembre", "d'octubre", "de novembre", "de desembre")
        );

        $this->page['medios'] = $medios;
        $this->page['weekDays'] = $weekDays;
        $this->page['months'] = $months;
        $this->page['activeLocale'] = $activeLocale;
    }

    public function onClear()
    {
        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();

        $years = MediaPost::select(DB::raw('YEAR(published_at) as year'))->where('classification_id', 1)->orderByDesc('year')->distinct()->get()->pluck('year');
        $filterMedios = Media::whereHas('posts', function ($query) {
            $query->where('classification_id', 1);
        })->get();
        $medios = MediaPost::where('classification_id', 1)->orderBy('published_at', 'desc')->paginate(9);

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
        $this->page['activeLocale'] = $activeLocale;
    }
}
