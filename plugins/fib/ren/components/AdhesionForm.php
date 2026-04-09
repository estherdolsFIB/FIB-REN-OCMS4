<?php namespace Fib\Ren\Components;

use Cms\Classes\ComponentBase;
use Fib\Ren\Models\Actor;
use Fib\Ren\Models\Contribution;
use Fib\Ren\Models\Aportation;
use Fib\Ren\Models\Apa;
use Fib\Ren\Models\Axis;

class AdhesionForm extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name'        => 'Formulario de adhesión',
            'description' => 'Carga los catálogos (actores, contribuciones, aportaciones) para el formulario de adhesión'
        ];
    }

    public function onRun()
    {
        $this->page['actors']        = Actor::orderBy('id')->get();
        $this->page['contributions'] = Contribution::orderBy('id')->get();
        $this->page['aportations']   = Aportation::orderBy('id')->get();
        $this->page['apas']          = Apa::orderBy('id')->get();
        $this->page['axes']          = Axis::orderBy('id')->get();
    }
}
