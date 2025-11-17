<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\CompanyClassification;
use Rw\Impulsabalears\Models\Governance;
use Rw\Impulsabalears\Models\GovernanceCompany;
use Rw\Impulsabalears\Models\ImpulseCompany;
use Rw\Impulsabalears\Models\Testimony;
use Rw\Impulsabalears\Models\Type;

/**
 * SerimpulsoInfo Component
 */
class SerimpulsoInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'serimpulsoInfo Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $companies = CompanyClassification::get();
        $anfitrions = CompanyClassification::where('type_id', 2)->paginate(8);
        $types = Type::get();
        $testimonials_slide = Testimony::slide()->get();
        $testimonials = Testimony::noSlide()->get();

        $this->page['companies'] = $companies;
        $this->page['anfitrions'] = $anfitrions;
        $this->page['types'] = $types;
        $this->page['testimonials_slide'] = $testimonials_slide;
        $this->page['testimonials_second_slide'] = $testimonials;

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

    public function onPartialPagination()
    {
        $page = post('page');

        $companies = CompanyClassification::get();
        $anfitrions = CompanyClassification::where('type_id', 2)->paginate(8);
        $types = Type::get();
        $testimonials_slide = Testimony::slide()->get();
        $testimonials = Testimony::noSlide()->first();

        $this->page['companies'] = $companies;
        $this->page['anfitrions'] = $anfitrions;
        $this->page['types'] = $types;
        $this->page['testimonials_slide'] = $testimonials_slide;
        $this->page['testimonials'] = $testimonials;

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
        $this->page['activeLocale'] = Translator::instance()->getLocale();
    }
}
