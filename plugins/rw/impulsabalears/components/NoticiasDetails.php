<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\Article;

/**
 * NoticiasDetails Component
 */
class NoticiasDetails extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'noticiasDetails Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $slug = $this->param('slug');

        $article = Article::transWhere('slug', $slug)->first();

        $this->page['article'] = $article;

        $translator = Translator::instance();

        $activeLocale = $translator->getLocale();

        $weekDays = array(
            "es" => array("Domingo","Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"),
            "ca" => array("Diumenge","Dilluns", "Dimarts", "Dimecres", "Dijous", "Divendres", "Dissabte")
        );

        $months = array(
            "es" => array("enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"),
            "ca" => array("gener", "febrer", "març", "abril", "maig", "juny", "juliol", "agost", "setembre", "octubre", "novembre", "desembre")
        );

        $this->page['weekDays'] = $weekDays;
        $this->page['months'] = $months;
        $this->page['activeLocale'] = $activeLocale;
    }
}
