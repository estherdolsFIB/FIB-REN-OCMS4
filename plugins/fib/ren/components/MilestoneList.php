<?php namespace Fib\Ren\Components;

use Cms\Classes\ComponentBase;
use Fib\Ren\Models\Milestone;

class MilestoneList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name'        => 'Milestone List',
            'description' => 'Listado de hitos del hub reN ordenados cronológicamente'
        ];
    }

    public function onRun()
    {
        $milestones = Milestone::where('active', true)
            ->orderBy('order')
            ->orderBy('date')
            ->get();

        $milestones->each(function ($m) {
            $m->date_label = \Carbon\Carbon::parse($m->date)
                ->locale('es')
                ->isoFormat('MMMM YYYY');
        });

        $this->page['milestones'] = $milestones;
    }
}
