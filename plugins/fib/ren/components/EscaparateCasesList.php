<?php namespace Fib\Ren\Components;

use Cms\Classes\ComponentBase;
use Fib\Ren\Models\RenCase;
use Fib\Ren\Models\Apa;
use Fib\Ren\Models\Axis;

class EscaparateCasesList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name'        => 'EscaparateCasesList Component',
            'description' => 'Listado de escaparates con filtros'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $cases = RenCase::with(['company', 'apas', 'axes', 'photo'])
            ->orderBy('id', 'desc')
            ->paginate(9);

        $apas = Apa::orderBy('description', 'asc')->get();
        $axes = Axis::orderBy('description', 'asc')->get();

        $this->page['cases'] = $cases;
        $this->page['apas'] = $apas;
        $this->page['axes'] = $axes;
    }

    public function onChangeFilters()
    {
        $apas_list = post('apas_list') ? explode(',', post('apas_list')) : [];
        $axes_list = post('axes_list') ? explode(',', post('axes_list')) : [];

        $query = RenCase::with(['company', 'apas', 'axes', 'photo'])
            ->whereNotNull('id');

        if (count($apas_list)) {
            $query->whereHas('apas', function ($q) use ($apas_list) {
                $q->whereIn('id', $apas_list);
            });
        }

        if (count($axes_list)) {
            $query->whereHas('axes', function ($q) use ($axes_list) {
                $q->whereIn('id', $axes_list);
            });
        }

        $cases = $query->orderBy('id', 'desc')->paginate(9);

        $this->page['cases'] = $cases;
    }
}