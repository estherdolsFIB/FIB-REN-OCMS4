<?php namespace Fib\Ren\Components;

use Cms\Classes\ComponentBase;
use Fib\Ren\Models\StaticText;

class StaticTexts extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'HUB Static Texts',
            'description' => 'Carga los textos estáticos del HUB'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $texts = StaticText::get();

        $this->page['texts'] = $texts;        
    }
}
