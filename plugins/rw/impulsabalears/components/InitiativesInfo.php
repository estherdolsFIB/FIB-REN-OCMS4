<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\NewInitiatives;
use RainLab\Translate\Classes\Translator;

class InitiativesInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'InitiativesInfo',
            'description' => 'Carga la información detallada de una iniciativa estratégica'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $slug = $this->param('slug');

        // Idioma actual (ca, es)
        $locale = Translator::instance()->getLocale();

        // Buscar por slug en el idioma actual
        $initiative = NewInitiatives::transWhere('slug', $slug, $locale)->first();

        if (!$initiative) {
            return $this->controller->run('404');
        }

        // Forzar contexto de traducción
        $initiative->translateContext($locale);

        $this->page['initiative'] = $initiative;
    }
}
