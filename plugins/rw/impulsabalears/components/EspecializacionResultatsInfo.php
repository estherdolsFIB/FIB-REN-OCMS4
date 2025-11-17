<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\EspecializacionDetail;
use Rw\Impulsabalears\Models\EspecializacionSector;
use Rw\Impulsabalears\Models\EspecializacionSubsector;
use Rw\Impulsabalears\Models\EspecializacionBranch;
use Rw\Impulsabalears\Models\EspecializacionIsland;
use Rw\Impulsabalears\Models\EspecializacionMunicipality;

class EspecializacionResultatsInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name'        => 'Especializacion Resultats Info',
            'description' => 'Muestra el gráfico Sunburst de especialización'
        ];
    }

    public function onRun()
    {
        $this->page['chartData']    = $this->getSunburstData();
        $this->page['territories']  = $this->getTerritoryOptions();
        $this->page['regionTotals'] = $this->getTotalsByRegion('BALEARS');
    }

    /** Nombre corto del sector: hasta la primera coma / separador. */
    private function shortSectorName(string $fullName): string
    {
        $name = trim($fullName);
        if ($name === '') return '—';
        $parts = preg_split('/\s*,\s*|\s*·\s*|\s*–\s*|\s*-\s*/u', $name, 2);
        return trim($parts[0] ?? $name);
    }

    /** Colores fijos por ID de sector. */
    private function sectorColorById(int $id): string
    {
        switch ($id) {
            case 1: return '#4CAF50';  // Agricultura
            case 2: return '#2196F3';  // Industria
            case 3: return '#BDBDBD';  // Construcción
            case 4: return '#FFC107';  // Servicios
            default: return '#9E9E9E';
        }
    }

    protected function getTotalsByRegionAndSector($region, $sectorId)
    {
        $query = EspecializacionDetail::query()
            ->where('id_sector', $sectorId)
            ->whereNull('id_subsector')
            ->whereNull('id_branch');

        if ($region !== 'BALEARS') {
            $query->where(function ($q) use ($region) {
                $q->whereHas('island', fn($q) => $q->where('island', $region))
                  ->orWhereHas('municipality', fn($q) => $q->where('municipality', $region));
            });
        } else {
            $query->whereNull('id_municipality');
        }

        $details = $query->with('sector')->get();

        if ($details->isEmpty()) {
            return [
                'totals'  => ['vab' => 0, 'empleo' => 0, 'empresas' => 0],
                'sectors' => []
            ];
        }

        $totals = $details->groupBy('id_sector')->mapWithKeys(function ($group, $id) {
            $sector   = optional($group->first())->sector;
            $full     = (string) ($sector->sector ?? '—');
            return [
                $id => [
                    'name'      => $this->shortSectorName($full), // corto (filas / leyenda)
                    'fullName'  => $full,                          // largo (título / tooltip)
                    'vab'       => (float) $group->sum('vab') / 1e6,
                    'empleo'    => (float) $group->sum('ocupation'),
                    'empresas'  => (float) $group->sum('companies')
                ]
            ];
        });

        $general = [
            'vab'      => $totals->sum('vab'),
            'empleo'   => $totals->sum('empleo'),
            'empresas' => $totals->sum('empresas')
        ];

        return [
            'totals'  => $general,
            'sectors' => $totals
        ];
    }

    protected function getTerritoryOptions()
    {
        $islandOrder = [2, 3, 4, 5];
        $islands = EspecializacionIsland::whereIn('id', $islandOrder)->get()->keyBy('id');

        $municipalities = EspecializacionMunicipality::with('island')
            ->orderBy('municipality')->get();

        $result = [
            'BALEARS'    => [],
            'Islas'      => [],
            'Municipios' => []
        ];

        foreach ($islandOrder as $islandId) {
            if (isset($islands[$islandId])) {
                $islandName = $islands[$islandId]->island;
                $result['Islas'][] = $islandName;
                $result['Municipios'][$islandName] = [];
            }
        }

        foreach ($municipalities as $mun) {
            $islandName = $mun->island->island ?? null;
            if ($islandName && isset($result['Municipios'][$islandName])) {
                $result['Municipios'][$islandName][] = $mun->municipality;
            }
        }

        return $result;
    }

    public function onUpdateRegion()
    {
        $region   = post('region');
        $sectorId = post('sectorId');

        $chartData = ($region === 'BALEARS')
            ? $this->getSunburstData()
            : $this->getSunburstDataByRegion($region);

        $totals = $this->getTotalsByRegion($region);

        if ($sectorId) {
            $totals['totals'] = $this->getSingleSectorRow($region, $sectorId);
        }

        return [
            'chartData'    => $chartData,
            'regionTotals' => $totals
        ];
    }

    protected function getSingleSectorRow($region, $sectorId)
    {
        $query = EspecializacionDetail::query()
            ->where('id_sector', $sectorId)
            ->whereNull('id_subsector')
            ->whereNull('id_branch');

        if ($region === 'BALEARS') {
            $query->whereNull('id_municipality');
        } else {
            $query->where(function ($q) use ($region) {
                $q->whereHas('island', fn($q) => $q->where('island', $region))
                  ->orWhereHas('municipality', fn($q) => $q->where('municipality', $region));
            });
        }

        $row = $query->first();

        if (!$row) {
            return [ 'vab' => 0, 'empleo' => 0, 'empresas' => 0 ];
        }

        return [
            'vab'      => (float) $row->vab / 1e6,
            'empleo'   => (float) $row->ocupation,
            'empresas' => (float) $row->companies
        ];
    }

    protected function getSunburstData()
    {
        $details = EspecializacionDetail::with([
            'island','municipality','sector','subsector','branch'
        ])->whereNull('id_municipality')->get();

        // Total real desde el registro ID 1
        $totalVabBaleares = optional(EspecializacionDetail::find(1))->vab ?? 0;

        return $this->buildSunburstDataFromDetails($details, $totalVabBaleares);
    }

    protected function getTotalsByRegion($region)
    {
        if ($region === 'BALEARS') {
            $global = EspecializacionDetail::find(1);
            $general = [
                'vab'      => $global->vab / 1e6,
                'empleo'   => $global->ocupation,
                'empresas' => $global->companies
            ];

            $sectorDetails = EspecializacionDetail::with('sector')
                ->whereNull('id_municipality')
                ->whereNull('id_subsector')
                ->whereNull('id_branch')
                ->whereNotNull('id_sector')
                ->get();

            $totals = $sectorDetails->groupBy('id_sector')->mapWithKeys(function ($group, $id) {
                $item   = $group->first();
                $sector = optional($item)->sector;
                $full   = (string) ($sector->sector ?? '—');
                return [
                    $id => [
                        'name'      => $this->shortSectorName($full),
                        'fullName'  => $full,
                        'vab'       => (float) $item->vab / 1e6,
                        'empleo'    => (float) $item->ocupation,
                        'empresas'  => (float) $item->companies
                    ]
                ];
            });

            return [
                'totals'  => $general,
                'sectors' => $totals
            ];
        }

        $query = EspecializacionDetail::query()
            ->whereNull('id_subsector')
            ->whereNull('id_branch')
            ->whereHas('sector');

        if ($region === 'BALEARS') {
            $query->whereNull('id_municipality');
        } else {
            $knownIslands = ['Eivissa','Mallorca','Menorca','Formentera'];
            if (in_array($region, $knownIslands)) {
                $query->whereHas('island', function ($q) use ($region) {
                    $q->where('island', $region);
                })->whereNull('id_municipality');
            } else {
                $query->whereHas('municipality', function ($q) use ($region) {
                    $q->where('municipality', $region);
                });
            }
        }

        $details = $query->with('sector')->get();

        $totals = $details->groupBy('id_sector')->mapWithKeys(function ($group, $id) {
            $sector  = optional($group->first())->sector;
            $full    = (string) ($sector->sector ?? '—');
            return [
                $id => [
                    'name'      => $this->shortSectorName($full),
                    'fullName'  => $full,
                    'vab'       => $group->sum('vab') / 1e6,
                    'empleo'    => $group->sum('ocupation'),
                    'empresas'  => $group->sum('companies')
                ]
            ];
        });

        $general = [
            'vab'      => $totals->sum('vab'),
            'empleo'   => $totals->sum('empleo'),
            'empresas' => $totals->sum('empresas')
        ];

        return [
            'totals'  => $general,
            'sectors' => $totals
        ];
    }

    protected function getSunburstDataByRegion($region)
    {
        $details = EspecializacionDetail::with([
            'island','municipality','sector','subsector','branch'
        ])
        ->whereHas('sector')
        ->where(function ($q) use ($region) {
            $q->whereHas('island', function ($q) use ($region) {
                $q->where('island', $region);
            })->orWhereHas('municipality', function ($q) use ($region) {
                $q->where('municipality', $region);
            });
        })
        ->get();

        return $this->buildSunburstDataFromDetails($details);
    }

    public function onSelectSunburstNode()
    {
        $nodeId = post('nodeId');
        $region = post('region');

        if (!str_starts_with($nodeId, 'subsector_')) return [];

        $subsectorId = (int) str_replace('subsector_', '', $nodeId);

        $subsectorQuery = EspecializacionDetail::with(['subsector','sector'])
            ->where('id_subsector', $subsectorId)
            ->whereNull('id_branch');

        if ($region === 'BALEARS') {
            $subsectorQuery->whereNull('id_municipality');
        } else {
            $subsectorQuery->where(function ($q) use ($region) {
                $q->whereHas('island', fn($q) => $q->where('island', $region))
                  ->orWhereHas('municipality', fn($q) => $q->where('municipality', $region));
            });
        }

        $subsectorRow = $subsectorQuery->first();

        if (!$subsectorRow) {
            return [
                'subsectorData' => ['vab' => 0, 'empleo' => 0, 'empresas' => 0],
                'percentages'   => [
                    'regional' => ['vab' => 0, 'empleo' => 0, 'empresas' => 0],
                    'sector'   => ['vab' => 0, 'empleo' => 0, 'empresas' => 0]
                ],
                'branches'  => [],
                'hasBranch' => 0
            ];
        }

        $hasBranch        = $subsectorRow->subsector->has_branch ?? 0;
        $subsectorVab     = (float) $subsectorRow->vab;
        $subsectorEmpleo  = (float) $subsectorRow->ocupation;
        $subsectorEmpresas= (float) $subsectorRow->companies;

        // % Regional
        $regionMap = ['Mallorca'=>2,'Menorca'=>3,'Eivissa'=>4,'Formentera'=>5,'BALEARS'=>1];

        $territoryQuery = EspecializacionDetail::query()
            ->whereNull('id_subsector')
            ->whereNull('id_branch');

        if (isset($regionMap[$region])) {
            $territoryQuery->where('id_island', $regionMap[$region])->whereNull('id_municipality');
        } else {
            $territoryQuery->whereHas('municipality', function ($q) use ($region) {
                $q->where('municipality', $region);
            });
        }

        $territoryRow = $territoryQuery->first();

        $territoryTotals = [
            'vab'      => $territoryRow ? (float) $territoryRow->vab       : 0,
            'empleo'   => $territoryRow ? (float) $territoryRow->ocupation : 0,
            'empresas' => $territoryRow ? (float) $territoryRow->companies : 0
        ];

        $percentRegional = [
            'vab'      => $territoryTotals['vab']      > 0 ? ($subsectorVab      / $territoryTotals['vab'])      * 100 : 0,
            'empleo'   => $territoryTotals['empleo']   > 0 ? ($subsectorEmpleo   / $territoryTotals['empleo'])   * 100 : 0,
            'empresas' => $territoryTotals['empresas'] > 0 ? ($subsectorEmpresas / $territoryTotals['empresas']) * 100 : 0
        ];

        // % Sector
        $sectorQuery = EspecializacionDetail::query()
            ->where('id_sector', $subsectorRow->id_sector)
            ->whereNull('id_subsector')
            ->whereNull('id_branch');

        if ($region === 'BALEARS') {
            $sectorQuery->whereNull('id_municipality');
        } else {
            $sectorQuery->where(function ($q) use ($region) {
                $q->whereHas('island', fn($q) => $q->where('island', $region))
                  ->orWhereHas('municipality', fn($q) => $q->where('municipality', $region));
            });
        }

        $sectorRow = $sectorQuery->first();

        $percentSector = [
            'vab'      => $sectorRow && $sectorRow->vab        > 0 ? ($subsectorRow->vab        / $sectorRow->vab)        * 100 : 0,
            'empleo'   => $sectorRow && $sectorRow->ocupation  > 0 ? ($subsectorRow->ocupation  / $sectorRow->ocupation)  * 100 : 0,
            'empresas' => $sectorRow && $sectorRow->companies  > 0 ? ($subsectorRow->companies  / $sectorRow->companies)  * 100 : 0
        ];

        // RAMAS
        $branchesQuery = EspecializacionDetail::with('branch')
            ->where('id_subsector', $subsectorId)
            ->whereNotNull('id_branch');

        if ($region === 'BALEARS') {
            $branchesQuery->whereNull('id_municipality');
        } else {
            $branchesQuery->where(function ($q) use ($region) {
                $q->whereHas('island', fn($q) => $q->where('island', $region))
                  ->orWhereHas('municipality', fn($q) => $q->where('municipality', $region));
            });
        }

        $branchesAbs = $branchesQuery->get()
            ->groupBy('id_branch')
            ->map(function ($group) {
                return [
                    'name'         => optional($group->first()->branch)->branch ?? 'Sin nombre',
                    'vab_abs'      => (float) $group->sum('vab'),
                    'empleo_abs'   => (float) $group->sum('ocupation'),
                    'empresas_abs' => (float) $group->sum('companies'),
                ];
            })
            ->filter(fn($it) => $it['vab_abs'] !== 0.0 || $it['empleo_abs'] !== 0.0 || $it['empresas_abs'] !== 0.0);

        $totalVab      = (float) $branchesAbs->sum('vab_abs');
        $totalEmpleo   = (float) $branchesAbs->sum('empleo_abs');
        $totalEmpresas = (float) $branchesAbs->sum('empresas_abs');

        $branches = $branchesAbs->map(function ($it) use ($totalVab, $totalEmpleo, $totalEmpresas) {
                $vabPct      = $totalVab      > 0 ? ($it['vab_abs']      / $totalVab)      * 100 : 0.0;
                $empleoPct   = $totalEmpleo   > 0 ? ($it['empleo_abs']   / $totalEmpleo)   * 100 : 0.0;
                $empresasPct = $totalEmpresas > 0 ? ($it['empresas_abs'] / $totalEmpresas) * 100 : 0.0;

                return [
                    'name'     => $it['name'],
                    'vab'      => $vabPct,
                    'empleo'   => $empleoPct,
                    'empresas' => $empresasPct,
                ];
            })
            ->sortByDesc('vab')
            ->values();

        return [
            'subsectorData' => [
                'vab'      => $subsectorVab,
                'empleo'   => $subsectorEmpleo,
                'empresas' => $subsectorEmpresas
            ],
            'percentages' => [
                'regional'   => $percentRegional,
                'sector'     => $percentSector,
                // En la fila se muestra corto:
                'sectorName' => $this->shortSectorName((string) ($subsectorRow->sector->sector ?? 'Sector')),
            ],
            'branches'  => $branches,
            'hasBranch' => (int) $hasBranch
        ];
    }

    protected function buildSunburstDataFromDetails($details, $totalVabOverride = null)
    {
        $data = [];

        $totalVab = $totalVabOverride ?? $details
            ->filter(fn($item) => is_null($item->id_subsector) && is_null($item->id_branch))
            ->unique('id_sector')
            ->sum('vab');

        $groupedBySector = $details->groupBy('id_sector');

        foreach ($groupedBySector as $sectorItems) {
            $sector = $sectorItems->first()->sector;
            if (!$sector) continue;

            $sectorId   = (int) $sector->id;
            $fullName   = (string) ($sector->sector ?? '—');
            $shortName  = $this->shortSectorName($fullName);

            // Fila exacta de sector para VAB correcto
            $sectorRow = $sectorItems->whereNull('id_subsector')->whereNull('id_branch')->first();
            $sectorVab = $sectorRow ? (float) $sectorRow->vab : 0;

            $data[] = [
                'id'     => 'sector_' . $sectorId,
                'name'   => $shortName,                       // corto (leyenda)
                'color'  => $this->sectorColorById($sectorId),
                'parent' => 'root',
                'custom' => [
                    'fullName'           => $fullName,        // largo (tooltip)
                    'percentVabRegional' => $totalVab > 0 ? round(($sectorVab / $totalVab) * 100, 1) : 0,
                    'vabFormatted'       => number_format($sectorVab, 0, ',', '.')
                ]
            ];

            $groupedBySubsector = $sectorItems->groupBy('id_subsector');

            foreach ($groupedBySubsector as $subsectorItems) {
                $subsector = $subsectorItems->first()->subsector;
                if (!$subsector) continue;

                $subsectorRow = $subsectorItems->whereNull('id_branch')->first();
                $subsectorVab = $subsectorRow ? (float) $subsectorRow->vab : 0;

                $data[] = [
                    'id'     => 'subsector_' . $subsector->id,
                    'name'   => (string) $subsector->subsector,
                    'parent' => 'sector_' . $sectorId,
                    'value'  => $subsectorVab,
                    'custom' => [
                        'percentVabRegional' => $totalVab > 0 ? round(($subsectorVab / $totalVab) * 100, 1) : 0,
                        'vabFormatted'       => number_format($subsectorVab, 0, ',', '.')
                    ]
                ];
            }
        }

        $data[] = [
            'id'    => 'root',
            'name'  => 'Balears',
            'color' => 'transparent'
        ];

        return collect($data)->unique('id')->values()->toArray();
    }

    public function getDetailsByIsland($islandName)
    {
        return EspecializacionDetail::with([
            'island','municipality','sector','subsector','branch'
        ])
        ->whereHas('island', function ($q) use ($islandName) {
            $q->where('island', $islandName);
        })
        ->get();
    }
}
