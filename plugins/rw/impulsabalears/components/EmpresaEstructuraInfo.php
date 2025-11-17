<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\EmpresaS1Company;
use Rw\Impulsabalears\Models\EmpresaS1Detail;
use Rw\Impulsabalears\Models\EmpresaS1Sector;
use Rw\Impulsabalears\Models\EmpresaS1View;

class EmpresaEstructuraInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'EmpresaEstructuraInfo Component',
            'description' => 'Componente para mostrar gráficos de ratios empresariales'
        ];
    }

    public function defineProperties()
    {
        return [
            'view' => [
                'title'       => 'Vista',
                'description' => 'Selecciona la vista (unidades u ocupación)',
                'type'        => 'dropdown',
                // IMPORTANTE: no usar textos como default; el valor ahora es el ID estable
                'default'     => '',
                'options'     => [$this, 'getViewOptions'],
            ],
        ];
    }

    /**
     * El dropdown devuelve el ID (clave estable) y muestra el name traducido
     */
    public function getViewOptions()
    {
        $options = [];
        foreach (EmpresaS1View::all() as $v) {
            // label en el idioma activo
            $options[(string) $v->id] = $v->getAttributeTranslated('name');
        }
        return $options;
    }

    public function onRun()
    {
        // Si no hay valor por defecto configurado, toma el primero
        $viewId = $this->property('view');
        if (!$viewId) {
            if ($first = EmpresaS1View::first()) {
                $viewId = (string) $first->id;
            }
        }

        $translator = Translator::instance();
        $this->page['activeLocale'] = $translator->getLocale();

        $this->page['views']         = $this->loadViews();
        $this->page['companiesData'] = $this->loadCompanyData($viewId);
        $this->page['companies']     = EmpresaS1Company::all();
        $this->page['colorMap']      = [
            '1' => 'var(--color-tertiary)',
            '2' => 'var(--color-secondary)',
            '3' => 'var(--color-grey)',
            '4' => 'var(--color-text)',
        ];
        $this->page['companyNames']  = EmpresaS1Company::all()->pluck('name', 'id');
    }

    public function onChangeView()
    {
        // Ahora 'view' es el ID de la fila seleccionada
        $viewId        = post('view');
        $companiesData = $this->loadCompanyData($viewId);

        return response()->json([
            'companiesDataJson' => $companiesData,
            'view'              => $viewId,
            'companyNames'      => EmpresaS1Company::all()->pluck('name', 'id'),
        ]);
    }

    protected function loadViews()
    {
        return EmpresaS1View::all();
    }

    /**
     * Determina si la vista seleccionada es "empleo" usando el valor base (locale por defecto),
     * para que no afecte la traducción (ocupación/ocupació).
     */
    protected function isEmpleo($viewParam): bool
    {
        // Si viene un ID (esperado)
        if (is_numeric($viewParam)) {
            if (!$row = EmpresaS1View::find($viewParam)) {
                return false;
            }
            $defaultLocale = Translator::instance()->getDefaultLocale();
            // name en el locale por defecto (valor base en BD)
            $base = mb_strtolower($row->getAttributeTranslated('name', $defaultLocale));
            $base = str_replace(['ó', 'ò'], 'o', $base);
            return $base === 'empleo';
        }

        // Compatibilidad si por alguna razón todavía llega el texto
        $v = mb_strtolower(trim($viewParam));
        $v = str_replace(['ó', 'ò'], 'o', $v);
        return in_array($v, ['empleo', 'ocupacion', 'ocupacio'], true);
    }

    protected function loadCompanyData($viewParam)
    {
        $isEmpleo = $this->isEmpleo($viewParam);

        $details = EmpresaS1Detail::with(['company', 'sector'])
            ->get()
            ->groupBy('companies_id');

        $results = [];

        foreach ($details as $companyId => $records) {
            $groupedBySector = $records->groupBy('sectors_id');

            foreach ($groupedBySector as $sectorId => $sectorRecords) {
                try {
                    $sector = EmpresaS1Sector::find($sectorId);
                    $sectorName = $sector ? $sector->getAttributeTranslated('name') : 'Sin sector';
                } catch (\Exception $e) {
                    \Log::error("Error al traducir el sector ID $sectorId: " . $e->getMessage());
                    $sectorName = 'Sin sector';
                }

                if (!isset($results[$companyId])) {
                    $results[$companyId] = [];
                }

                $data = [
                    'sector_id'    => $sectorId,
                    'sector_name'  => $sectorName,
                    'companies_id' => $companyId,
                ];

                if ($isEmpleo) {
                    $data['value_ocup'] = $sectorRecords->sum('value_ocup');
                    $data['var_ocup']   = $sectorRecords->avg('var_ocup');
                } else {
                    $data['value_unit'] = $sectorRecords->sum('value_unit');
                    $data['var_unit']   = $sectorRecords->avg('var_unit');
                }

                $results[$companyId][] = $data;
            }
        }

        return $results;
    }
}
