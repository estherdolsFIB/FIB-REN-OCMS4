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
            ->get()
            ->sortBy('term')
            ->groupBy(function ($t) {
                $letter = mb_strtoupper(mb_substr($t->term, 0, 1));
                return strtr($letter, [
                    'À'=>'A','Á'=>'A',
                    'È'=>'E','É'=>'E',
                    'Ì'=>'I','Í'=>'I',
                    'Ò'=>'O','Ó'=>'O',
                    'Ù'=>'U','Ú'=>'U',
                ]);
            })
            ->toArray();
    }
}
