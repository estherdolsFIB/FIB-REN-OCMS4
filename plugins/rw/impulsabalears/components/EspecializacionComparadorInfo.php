<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\EspecializacionDetail;
use Rw\Impulsabalears\Models\EspecializacionIsland;
use Rw\Impulsabalears\Models\EspecializacionMunicipality;
use Rw\Impulsabalears\Models\EspecializacionBranch;

class EspecializacionComparadorInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name'        => 'Especializacion Comparador Info',
            'description' => 'Comparador visual entre regiones y Baleares'
        ];
    }

    public function onRun()
    {
        $this->page['territories'] = $this->getTerritoryOptions();

         // Izquierda: BALEARS 
    $this->page['leftChart']   = $this->getSunburstDataByRegion('BALEARS');
    $this->page['leftTotals']  = $this->getTotalsByRegion('BALEARS');

    // Derecha: MALLORCA 
    $this->page['rightChart']  = $this->getSunburstDataByRegion('Mallorca');
    $this->page['rightTotals'] = $this->getTotalsByRegion('Mallorca');
    }

    public function onCompareRegions()
    {
        $regionLeft  = post('regionLeft');
        $regionRight = post('regionRight');

        return [
            'leftChart'  => $this->getSunburstDataByRegion($regionLeft),
            'rightChart' => $this->getSunburstDataByRegion($regionRight),
            'leftTotals' => $this->getTotalsByRegion($regionLeft),
            'rightTotals'=> $this->getTotalsByRegion($regionRight)
        ];
    }

    public function onSelectSunburstNode()
    {
        $nodeId = post('nodeId');
        $region = post('region');

        if (!$nodeId) {
            return ['error' => 'Nodo inválido'];
        }

        $isSubsector = str_starts_with($nodeId, 'subsector_');
        $isSector    = str_starts_with($nodeId, 'sector_');

        if (!$isSubsector && !$isSector) {
            return ['error' => 'Tipo de nodo no soportado'];
        }

        $id = (int) str_replace(['subsector_', 'sector_'], '', $nodeId);
        $knownIslands = ['Eivissa', 'Mallorca', 'Menorca', 'Formentera'];

        if ($isSubsector) {
            $subsectorQuery = EspecializacionDetail::with(['subsector', 'sector'])
                ->where('id_subsector', $id)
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
                    'percentages' => [
                        'regional' => ['vab' => 0, 'empleo' => 0, 'empresas' => 0],
                        'sector'   => ['vab' => 0, 'empleo' => 0, 'empresas' => 0],
                        'sectorName' => ''
                    ],
                    'branches' => [],
                    'hasBranch' => 0
                ];
            }

            $hasBranch         = $subsectorRow->subsector->has_branch ?? 0;
            $subsectorVab      = (float) $subsectorRow->vab;
            $subsectorEmpleo   = (float) $subsectorRow->ocupation;
            $subsectorEmpresas = (float) $subsectorRow->companies;

            // ---------- Porcentaje regional ----------
            $regionMap = [
                'Mallorca'   => 2,
                'Menorca'    => 3,
                'Eivissa'    => 4,
                'Formentera' => 5,
                'BALEARS'    => 1
            ];

            $territoryQuery = EspecializacionDetail::query()
                ->whereNull('id_subsector')
                ->whereNull('id_branch')
                ->whereNotNull('id_sector');

            if (isset($regionMap[$region])) {
                $territoryQuery->where('id_island', $regionMap[$region])
                               ->whereNull('id_municipality');
            } else {
                $territoryQuery->whereHas('municipality', fn($q) => $q->where('municipality', $region));
            }

            $rows = $territoryQuery->get();

            $territoryTotals = [
                'vab'      => $rows->sum('vab'),
                'empleo'   => $rows->sum('ocupation'),
                'empresas' => $rows->sum('companies')
            ];

            $percentRegional = [
                'vab'      => $territoryTotals['vab']      > 0 ? round(($subsectorVab      / $territoryTotals['vab'])      * 100, 1) : 0,
                'empleo'   => $territoryTotals['empleo']   > 0 ? round(($subsectorEmpleo   / $territoryTotals['empleo'])   * 100, 1) : 0,
                'empresas' => $territoryTotals['empresas'] > 0 ? round(($subsectorEmpresas / $territoryTotals['empresas']) * 100, 1) : 0
            ];

            // ---------- Porcentaje sobre su sector ----------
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
                'vab'      => $sectorRow && $sectorRow->vab        > 0 ? round(($subsectorVab      / $sectorRow->vab)        * 100, 1) : 0,
                'empleo'   => $sectorRow && $sectorRow->ocupation  > 0 ? round(($subsectorEmpleo   / $sectorRow->ocupation)  * 100, 1) : 0,
                'empresas' => $sectorRow && $sectorRow->companies  > 0 ? round(($subsectorEmpresas / $sectorRow->companies)  * 100, 1) : 0
            ];

            // ---------- Ramas ----------
            $branchesQuery = EspecializacionDetail::with('branch')
                ->where('id_subsector', $id)
                ->whereNotNull('id_branch');

            if ($region === 'BALEARS') {
                $branchesQuery->whereNull('id_municipality');
            } else {
                $branchesQuery->where(function ($q) use ($region) {
                    $q->whereHas('island', fn($q) => $q->where('island', $region))
                      ->orWhereHas('municipality', fn($q) => $q->where('municipality', $region));
                });
            }

            $branchDetails = $branchesQuery->get()->groupBy('id_branch')->map(function ($group) {
                return [
                    'name'     => optional($group->first()->branch)->branch ?? 'Sin nombre',
                    'vab'      => $group->sum('vab'),
                    'empleo'   => $group->sum('ocupation'),
                    'empresas' => $group->sum('companies')
                ];
            });

            $totalVab       = $branchDetails->sum('vab');
            $totalEmpleo    = $branchDetails->sum('empleo');
            $totalEmpresas  = $branchDetails->sum('empresas');

            $branches = $branchDetails->map(function ($item) use ($totalVab, $totalEmpleo, $totalEmpresas) {
                return [
                    'name'     => $item['name'],
                    'vab'      => $totalVab      > 0 ? round(($item['vab']      / $totalVab)      * 100, 1) : 0,
                    'empleo'   => $totalEmpleo   > 0 ? round(($item['empleo']   / $totalEmpleo)   * 100, 1) : 0,
                    'empresas' => $totalEmpresas > 0 ? round(($item['empresas'] / $totalEmpresas) * 100, 1) : 0
                ];
            })->values();

            return [
                'subsectorData' => [
                    'vab'      => round($subsectorVab / 1e6, 2), // solo para mostrar (millones)
                    'empleo'   => round($subsectorEmpleo),
                    'empresas' => round($subsectorEmpresas)
                ],
                'percentages' => [
                    'regional'   => $percentRegional,
                    'sector'     => $percentSector,
                    'sectorName' => ucfirst($subsectorRow->sector->sector ?? '')
                ],
                'branches'  => $branches,
                'hasBranch' => (int) ($hasBranch && $branchDetails->count() > 0)
            ];
        }

        // -----------------------------
        // Si es SECTOR (no subsector)
        // -----------------------------
        $query = EspecializacionDetail::query()
            ->where('id_sector', $id)
            ->whereNull('id_subsector')
            ->whereNull('id_branch');

        if ($region === 'BALEARS') {
            $query->whereNull('id_municipality');
        } elseif (in_array($region, $knownIslands)) {
            $query->whereHas('island', fn($q) => $q->where('island', $region))
                  ->whereNull('id_municipality');
        } else {
            $query->whereHas('municipality', fn($q) => $q->where('municipality', $region));
        }

        $row = $query->first();

        // Valores para MOSTRAR (redondeados)
        $entityData = [
            'vab'      => $row ? round($row->vab / 1e6, 2) : 0,   // millones €
            'empleo'   => $row ? round($row->ocupation) : 0,
            'empresas' => $row ? round($row->companies) : 0
        ];

        // Valores RAW para calcular porcentajes (sin dividir entre 1e6)
        $sectorRaw = [
            'vab'      => $row ? (float) $row->vab : 0.0,
            'empleo'   => $row ? (float) $row->ocupation : 0.0,
            'empresas' => $row ? (float) $row->companies : 0.0
        ];

        $totalesRaw = $this->getTotalsByRegionRaw($region); // suma de los 4 sectores del territorio (raw)
        $sectorName = ($row && $row->sector) ? $row->sector->sector : '';

        // % regional del sector = sector / total del territorio (RAW)
        $percentages = [
            'regional' => [
                'vab'      => $totalesRaw['vab']      > 0 ? round(($sectorRaw['vab']      / $totalesRaw['vab'])      * 100, 1) : 0,
                'empleo'   => $totalesRaw['empleo']   > 0 ? round(($sectorRaw['empleo']   / $totalesRaw['empleo'])   * 100, 1) : 0,
                'empresas' => $totalesRaw['empresas'] > 0 ? round(($sectorRaw['empresas'] / $totalesRaw['empresas']) * 100, 1) : 0
            ],
            'sector'     => null,
            'sectorName' => $sectorName
        ];

        return [
            'sectorData'  => $entityData,
            'percentages' => $percentages
        ];
    }

    /**
     * Totales (redondeados) para mostrar en la tabla.
     */
    protected function getTotalsByRegion($region)
    {
        if ($region === 'BALEARS') {
            $totalRow = EspecializacionDetail::find(1);
            return [
                'vab'      => round(($totalRow->vab ?? 0) / 1e6, 2),
                'empleo'   => round($totalRow->ocupation ?? 0),
                'empresas' => round($totalRow->companies ?? 0)
            ];
        }

        $query = EspecializacionDetail::query()
            ->whereNull('id_subsector')
            ->whereNull('id_branch')
            ->whereHas('sector');

        $knownIslands = ['Eivissa', 'Mallorca', 'Menorca', 'Formentera'];
        if (in_array($region, $knownIslands)) {
            $query->whereHas('island', fn($q) => $q->where('island', $region))
                  ->whereNull('id_municipality');
        } else {
            $query->whereHas('municipality', fn($q) => $q->where('municipality', $region));
        }

        $data = $query->get();

        return [
            'vab'      => round($data->sum('vab') / 1e6, 2),
            'empleo'   => round($data->sum('ocupation')),
            'empresas' => round($data->sum('companies'))
        ];
    }

    /**
     * Totales RAW (sin dividir entre 1e6) para calcular porcentajes con precisión.
     */
    protected function getTotalsByRegionRaw($region)
    {
        if ($region === 'BALEARS') {
            $totalRow = EspecializacionDetail::find(1);
            return [
                'vab'      => (float) ($totalRow->vab ?? 0),
                'empleo'   => (float) ($totalRow->ocupation ?? 0),
                'empresas' => (float) ($totalRow->companies ?? 0)
            ];
        }

        $query = EspecializacionDetail::query()
            ->whereNull('id_subsector')
            ->whereNull('id_branch')
            ->whereHas('sector');

        $knownIslands = ['Eivissa', 'Mallorca', 'Menorca', 'Formentera'];
        if (in_array($region, $knownIslands)) {
            $query->whereHas('island', fn($q) => $q->where('island', $region))
                  ->whereNull('id_municipality');
        } else {
            $query->whereHas('municipality', fn($q) => $q->where('municipality', $region));
        }

        $data = $query->get();

        return [
            'vab'      => (float) $data->sum('vab'),
            'empleo'   => (float) $data->sum('ocupation'),
            'empresas' => (float) $data->sum('companies')
        ];
    }

    protected function getSunburstDataByRegion($region)
    {
        $query = EspecializacionDetail::with(['sector', 'subsector'])
            ->whereHas('sector');

        $knownIslands = ['Eivissa', 'Mallorca', 'Menorca', 'Formentera'];

        if ($region === 'BALEARS') {
            $query->whereNull('id_municipality');
        } elseif (in_array($region, $knownIslands)) {
            $query->whereHas('island', fn($q) => $q->where('island', $region))
                  ->whereNull('id_municipality');
        } else {
            $query->whereHas('municipality', fn($q) => $q->where('municipality', $region));
        }

        $details = $query->get();
        return $this->buildSunburstDataFromDetails($details);
    }

    protected function buildSunburstDataFromDetails($details)
    {
        $data = [];

        // Filtra solo las filas base de sector (sin subsector ni branch)
        $sectorRows = $details
            ->filter(fn($item) => is_null($item->id_subsector) && is_null($item->id_branch))
            ->unique('id_sector');

        // Total VAB base
        $totalVab = $sectorRows->sum('vab');

        $groupedBySector = $details->groupBy('id_sector');

        foreach ($groupedBySector as $sectorId => $sectorGroup) {
            $sector = $sectorGroup->first()->sector;
            if (!$sector) continue;

            $sectorBaseRow = $sectorGroup->first(function ($row) {
                return is_null($row->id_subsector) && is_null($row->id_branch);
            });
            if (!$sectorBaseRow) continue;

            $sectorVab = (float) $sectorBaseRow->vab;

            $data[] = [
                'id'     => 'sector_' . $sectorId,
                'name'   => $sector->sector,
                'parent' => 'root',
                'custom' => [
                    'percentVabRegional' => $totalVab > 0 ? round(($sectorVab / $totalVab) * 100, 1) : 0,
                    'vabFormatted'       => number_format($sectorVab, 0, ',', '.')
                ]
            ];

            // Subsectores
            $subsectorGroups = $sectorGroup->filter(function ($row) {
                return !is_null($row->id_subsector);
            })->groupBy('id_subsector');

            foreach ($subsectorGroups as $subId => $rows) {
                $sub = $rows->first()->subsector;
                if (!$sub) continue;

                $baseRow = $rows->first(function ($r) {
                    return is_null($r->id_branch);
                });

                if (!$baseRow) continue;

                $subVab = (float) $baseRow->vab;
                $percent = $totalVab > 0 ? round(($subVab / $totalVab) * 100, 1) : 0;

                $data[] = [
                    'id'     => 'subsector_' . $sub->id,
                    'name'   => $sub->subsector,
                    'parent' => 'sector_' . $sectorId,
                    'value'  => $subVab,
                    'custom' => [
                        'percentVabRegional' => $percent,
                        'vabFormatted'       => number_format($subVab, 0, ',', '.')
                    ]
                ];
            }
        }

        $data[] = [
            'id'    => 'root',
            'name'  => 'Total',
            'color' => 'transparent'
        ];

        return array_values($data);
    }

    protected function getTerritoryOptions()
    {
        $islandOrder   = [2, 3, 4, 5];
        $islands       = EspecializacionIsland::whereIn('id', $islandOrder)->get()->keyBy('id');
        $municipalities= EspecializacionMunicipality::with('island')->orderBy('municipality')->get();

        $result = ['Islas' => [], 'Municipios' => []];

        foreach ($islandOrder as $islandId) {
            if (isset($islands[$islandId])) {
                $islandName = (string) $islands[$islandId]->island;
                $result['Islas'][] = $islandName;
                $result['Municipios'][$islandName] = [];
            }
        }

        foreach ($municipalities as $mun) {
            $islandName = $mun->island->island ?? null;
            if ($islandName && isset($result['Municipios'][$islandName])) {
                $result['Municipios'][$islandName][] = (string) $mun->municipality;
            }
        }

        return $result;
    }
}
