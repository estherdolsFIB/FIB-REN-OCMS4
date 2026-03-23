<?php namespace Fib\Ren\Components;

use Cms\Classes\ComponentBase;
use Fib\Ren\Models\Voice;
use Fib\Ren\Models\VoiceQuestion;

class VoiceDetails extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name'        => 'Voice Detail',
            'description' => 'Detalle de una voz circular'
        ];
    }

     public function onRun()
    {
        $slug = $this->param('slug');

        $voice = Voice::with(['company', 'questions'])
            ->where('slug', $slug)
            ->first();

        if (!$voice) {
            return \Response::make($this->controller->run('404'), 404);
        }

        $this->page['voice'] = $voice;
        $this->page['questions'] = $voice->questions;
    }

}