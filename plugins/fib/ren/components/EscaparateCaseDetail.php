<?php namespace Fib\Ren\Components;

use Cms\Classes\ComponentBase;
use Fib\Ren\Models\RenCase;

class EscaparateCaseDetail extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name'        => 'EscaparateCaseDetail Component',
            'description' => 'Detalle de un escaparate reN'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $slug = $this->param('slug');
        $case = RenCase::with(['company', 'apas', 'axes', 'photo', 'fileupload1', 'fileupload2', 'fileupload3', 'fileupload4'])
            ->where('slug', $slug)
            ->first();

        if (!$case) {
            return $this->controller->run('404');
        }

        $this->page['case'] = $case;
    }
}
