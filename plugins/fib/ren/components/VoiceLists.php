<?php namespace Fib\Ren\Components;

use Cms\Classes\ComponentBase;
use Fib\Ren\Models\Voice;

class VoiceLists extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name'        => 'Voices List',
            'description' => 'Listado de voces circulares'
        ];
    }

    public function onRun()
    {
        $this->page['voices'] = Voice::with('company')
            ->orderBy('sort_order', 'asc')
            ->get();
    }
}