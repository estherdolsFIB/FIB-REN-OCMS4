<?php namespace Fib\Ren\Components;

use Cms\Classes\ComponentBase;
use Fib\Ren\Models\GlossaryTerm;

class GlossaryList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name'        => 'Glossary List',
            'description' => 'Listado de términos del glosario agrupados por letra'
        ];
    }

    public function onRun()
    {
        $this->page['termsByLetter'] = GlossaryTerm::where('is_published', true)
            ->orderBy('term')
            ->get()
            ->groupBy(function ($t) {
                return mb_strtoupper(mb_substr($t->term, 0, 1));
            })
            ->toArray();
    }
}
