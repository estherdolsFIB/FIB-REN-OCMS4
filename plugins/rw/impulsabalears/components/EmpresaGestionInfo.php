<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\EmpresaClasificationGroup;
use Rw\Impulsabalears\Models\EmpresaClasification;
use Rw\Impulsabalears\Models\EmpresaDetail;
use Rw\Impulsabalears\Models\EmpresaRatio;
use Rw\Impulsabalears\Models\EmpresaRatioGroup;

class EmpresaGestionInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'EmpresaGestionInfo Component',
            'description' => 'Componente para mostrar gráficos de ratios empresariales'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $translator = Translator::instance();
        $this->page['activeLocale'] = $translator->getLocale();

        $this->page['ratioGroups'] = EmpresaRatioGroup::select('id', 'name')->get();
        $this->page['clasificationGroups'] = EmpresaClasificationGroup::select('id', 'name')->get();

        $ratios = EmpresaRatio::where('ratiogroups_id', 1)->get();

        $ratiosOrdenados = $this->ordenarRatios($ratios);
        $this->page['ratios'] = $ratiosOrdenados->values();

        $this->page['GestionchartData'] = json_encode($this->generarChartData($ratiosOrdenados, 1));

        
    }
    public function onFilterData()
    {
        $ratiosGroupId = post('ratios_id');
        $clasGroupId = post('clasificationsgroups_id');
    
        if (!$ratiosGroupId || !$clasGroupId) {
            return ['#chart-data-json' => '<div id="chart-data-json" style="display:none;">[]</div>'];
        }
    
        $ratios = EmpresaRatio::where('ratiogroups_id', $ratiosGroupId)->get();
    
        if ($ratios->isEmpty()) {
            return ['#chart-data-json' => '<div id="chart-data-json" style="display:none;">[]</div>'];
        }
    
        $ratiosOrdenados = $this->ordenarRatios($ratios);
        $chartData = $this->generarChartData($ratiosOrdenados, $clasGroupId);
    
        return [
            '#chart-data-json' => '<div id="chart-data-json" style="display:none;">' . e(json_encode($chartData)) . '</div>'
        ];
    }
    

    private function ordenarRatios($ratios)
    {
        $ordenados = collect();
        $padres = $ratios->whereNull('sub_id')->sortBy('id');

        foreach ($padres as $padre) {
            $ordenados->push($padre);
            foreach ($ratios->where('sub_id', $padre->id)->sortBy('id') as $hijo) {
                $ordenados->push($hijo);
            }
        }

        return $ordenados;
    }

    private function generarChartData($ratios, $clasGroupId)
{
    $result = [];

    foreach ($ratios as $ratio) {
        $query = EmpresaDetail::with('clasification')
            ->leftJoin('rw_impulsabalears_empresa_clasifications', 'rw_impulsabalears_empresa_clasifications.id', '=', 'rw_impulsabalears_empresa_details.clasifications_id')
            ->where('ratios_id', $ratio->id)
            ->where(function ($q) use ($clasGroupId) {
                $q->where('rw_impulsabalears_empresa_clasifications.clasificationsgroups_id', $clasGroupId)
                  ->orWhere('rw_impulsabalears_empresa_clasifications.id', 1); // ID 1 = Total empresas / Balears
            })
            ->get();

        // Buscar valor de Balears
        $balearsItem = $query->firstWhere('clasifications_id', 1);
        $valorBalears = floatval($balearsItem->value ?? 0);

        $series = [];

        foreach ($query as $item) {
            $clas = $item->clasification;
            $name = $item->clasifications_id == 1 ? 'Total empresas' : ($clas ? $clas->name : 'Sin nombre');

            $colorCode = $clas ? $clas->color : null;
            switch ($colorCode) {
                case 1: $color = '--color-primary'; break;
                case 2: $color = '--color-secondary'; break;
                case 3: $color = '--color-grey'; break;
                case 4: $color = '--color-text'; break;
                default: $color = '--color-background'; break;
            }


            // Usar directamente el valor de areaaspa para zVisual
            $valorReal = is_null($item->value) ? null : floatval($item->value);
            $zVisual = is_null($item->areaaspa) ? null : floatval($item->areaaspa);
            $zVisual = is_null($zVisual) ? null : max(0, min($zVisual, 100)); // Limitar entre 0 y 100
            

            // Cálculo de zVisual por regla de tres
          /*  $valorReal = floatval($item->value ?? 0);
            $zVisual = 0;
            if ($valorBalears > 0) {
                $zVisual = (abs($valorReal) * 50) / $valorBalears;
                $zVisual = max(0, min($zVisual, 100)); // Limitar entre 0 y 100
            }
*/
            $series[] = [
                'name' => $name,
                'data' => [[
                    'y' => 10, // para mantener el grosor visual igual
                    'z' => $zVisual,
                    'color' => $color,
                    'custom' => [
                        'unit' => ($item->unit === '€') ? 'euro' : $item->unit,
                        'ratios_id' => $item->ratios_id,
                        'clasifications_id' => $item->clasifications_id,
                        'sub_id' => $ratio->sub_id,
                    'year2' => is_null($item->year2) ? null : floatval($item->year2),
'year3' => is_null($item->year3) ? null : floatval($item->year3),
'year4' => is_null($item->year4) ? null : floatval($item->year4),
'year5' => is_null($item->year5) ? null : floatval($item->year5),
'year6' => is_null($item->year6) ? null : floatval($item->year6),

                        'zOriginal' => $valorReal,
                        'definition' => $ratio->definition,
                        'numdec' => $item->numdec ?? 1,
                    ]
                ]]
            ];
            
        }

        $result[] = [
            'id' => $ratio->id,
            'name' => $ratio->name,
            'description' => $ratio->description,
            'definition' => $ratio->definition,
            'ratiogroups_id' => $ratio->ratiogroups_id,
            'clasificationsgroups_id' => $clasGroupId,
            'series' => $series
        ];
    }

    return $result;
}

}