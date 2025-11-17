<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Cms\Classes\Theme;
use Rw\Impulsabalears\Models\EspecializacionDetailIsland;
use Rw\Impulsabalears\Models\EspecializacionDetailMunicipality;
use Rw\Impulsabalears\Models\EspecializacionSectorBalear;

class EspecializacionIntraregionalInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name'        => 'EspecializacionIntraregionalInfo',
            'description' => 'Conmutador + bloques de sectores / subsectores + panel datos'
        ];
    }

    public function onRun()
    {
        // Modo por defecto
        $this->page['modo'] = 'municipios';
        $this->page['sectoresPrincipales'] = $this->getSectoresPrincipales();
    }

    /* =========================
       Sectores / Subsectores
       ========================= */
    public function getSectoresPrincipales()
    {
        // Filas de sector (sin subsector) limitadas a los 4 sectores por ID (1..4)
        $sectores = EspecializacionSectorBalear::whereNull('id_subsector')
            ->whereIn('id_sector', [1, 2, 3, 4])
            ->orderBy('id_sector')
            ->get();

        foreach ($sectores as $s) {
            $full = trim((string) $s->description);
            $s->full_description  = $full;                     // texto largo tal cual BD
            $s->short_description = $this->shortFromText($full); // corto derivado del largo
        }
        return $sectores;
    }

    /** Nombre corto: texto anterior a la primera coma / punto medio / guion. */
    private function shortFromText(?string $text): string
    {
        $t = trim((string)$text);
        if ($t === '') return '—';
        // separadores: coma, punto medio, guion, en-dash
        $parts = preg_split('/\s*,\s*|\s*·\s*|\s*-\s*|\s*–\s*/u', $t, 2);
        return trim($parts[0] ?? $t);
    }

    public function onGetSubsectores()
    {
        $sectorParam = post('sector_id');

        // si no viene sector, devolvemos lista vacía
        if ($sectorParam === null || $sectorParam === '') {
            return ['payload' => ['subsectores' => []]];
        }

        // admitimos id del sector (1..4) o id de fila y lo resolvemos a id_sector
        $sectorCode = (int) $sectorParam;
        if (!in_array($sectorCode, [1, 2, 3, 4], true)) {
            $row = EspecializacionSectorBalear::find($sectorParam);
            if ($row && $row->id_sector) {
                $sectorCode = (int) $row->id_sector;
            }
        }

        // subsectores del sector seleccionado (todo por ID, nada por nombre)
        $subsectores = EspecializacionSectorBalear::query()
            ->where('id_sector', $sectorCode)
            ->whereNotNull('id_subsector')
            ->where('id_subsector', '<>', '')
            ->orderBy('id_subsector')
            ->get();

        // Serializamos a JSON de front (con corto y largo desde BD)
        $items = [];
        foreach ($subsectores as $sub) {
            $full = trim((string) ($sub->description ?? ''));
            $items[] = [
                'id'                => (int) $sub->id,           // PK real (1..22, etc.)
                'id_sector'         => (int) $sub->id_sector,    // 1..4
                'id_subsector'      => (string) $sub->id_subsector,
                'section'           => trim((string) $sub->section), // "A", "B", ...
                'full_description'  => $full,
                'short_description' => $this->shortFromText($full),
                'description'       => $full,
            ];
        }

        return ['payload' => ['subsectores' => $items]];
    }

    /* =========================
       Modo mapa
       ========================= */
    public function onChangeModo()
    {
        $modo = post('modo') === 'islas' ? 'islas' : 'municipios';
        $this->page['modo'] = $modo;
        return [];
    }

    /* ======================================================
       GeoJSON enriquecido con datos de BD (rápido)
       ====================================================== */
    public function onGetGeojson()
    {
        $modo = post('modo') === 'islas' ? 'islas' : 'municipios';
        $mapa = (int) post('mapa');
        if (!$mapa) {
            return \Response::make(json_encode(['error' => 'Parámetro "mapa" requerido']), 400, ['Content-Type' => 'application/json']);
        }

        try {
            $geo = $this->buildEnrichedGeojson($modo, $mapa);
            return \Response::make(json_encode($geo, JSON_UNESCAPED_UNICODE), 200, ['Content-Type' => 'application/json']);
        } catch (\Throwable $e) {
            return \Response::make(json_encode(['error' => $e->getMessage()]), 500, ['Content-Type' => 'application/json']);
        }
    }

    /**
     * Construye el GeoJSON combinando el fichero base del tema con los valores de BD.
     * Añade por feature: ind_esp, ind_esp_2022, pes, pes_2022 (+ alias Mapa_* para compatibilidad)
     */
    private function buildEnrichedGeojson(string $modo, int $mapa): array
    {
        $basePath = $this->themePath('assets/geojson/' . ($modo === 'islas'
            ? 'IESP_Illes_2025.geojson'
            : 'IESP_Municipis_2025.geojson'));

        if (!is_file($basePath)) {
            throw new \RuntimeException('No se encuentra el GeoJSON base en: ' . $basePath);
        }

        $json = json_decode(file_get_contents($basePath), true);
        if (!is_array($json) || !isset($json['features']) || !is_array($json['features'])) {
            throw new \RuntimeException('GeoJSON inválido.');
        }

        // Mapa de valores desde BD por ID
        if ($modo === 'islas') {
            $rows = EspecializacionDetailIsland::with('island')
                ->where('id_sectors_balear', $mapa)
                ->get();
            $byId = [];
            foreach ($rows as $r) {
                $byId[(int)$r->id_island] = [
                    'ind_esp'      => (float)($r->ind_esp ?? 0),
                    'ind_esp_2022' => (float)($r->ind_esp_2022 ?? 0),
                    'pes'          => (float)($r->pes ?? 0),
                    'pes_2022'     => (float)($r->pes_2022 ?? 0),
                ];
            }
            // Enriquecer features
            foreach ($json['features'] as &$feat) {
                $p = $feat['properties'] ?? [];
                $fid = null;
                // Intenta varias claves típicas de los geojson de islas
                foreach (['island_id','id_island','id','codi'] as $k) {
                    if (isset($p[$k]) && $p[$k] !== '') { $fid = (int)$p[$k]; break; }
                }
                if ($fid && isset($byId[$fid])) {
                    $vals = $byId[$fid];
                    $p['ind_esp']       = $vals['ind_esp'];
                    $p['ind_esp_2022']  = $vals['ind_esp_2022'];
                    $p['pes']           = $vals['pes'];
                    $p['pes_2022']      = $vals['pes_2022'];
                    // Alias compatibles con el front
                    $p['Mapa_'.$mapa.'_indice'] = $vals['ind_esp'];
                    $p['Mapa_'.$mapa.'_pes']    = $vals['pes'];
                    $feat['properties'] = $p;
                }
            }
            unset($feat);
        } else {
            // municipios
            $rows = EspecializacionDetailMunicipality::with('municipality')
                ->where('id_sectors_balear', $mapa)
                ->get();
            $byId = [];
            foreach ($rows as $r) {
                $byId[(int)$r->id_municipality] = [
                    'ind_esp'      => (float)($r->ind_esp ?? 0),
                    'ind_esp_2022' => (float)($r->ind_esp_2022 ?? 0),
                    'pes'          => (float)($r->pes ?? 0),
                    'pes_2022'     => (float)($r->pes_2022 ?? 0),
                ];
            }
            foreach ($json['features'] as &$feat) {
                $p = $feat['properties'] ?? [];
                $fid = null;
                // Claves típicas en geojson de municipios
                foreach (['id_municipality','id','codi'] as $k) {
                    if (isset($p[$k]) && $p[$k] !== '') { $fid = (int)$p[$k]; break; }
                }
                if ($fid && isset($byId[$fid])) {
                    $vals = $byId[$fid];
                    $p['ind_esp']       = $vals['ind_esp'];
                    $p['ind_esp_2022']  = $vals['ind_esp_2022'];
                    $p['pes']           = $vals['pes'];
                    $p['pes_2022']      = $vals['pes_2022'];
                    // Alias compatibles con el front
                    $p['Mapa_'.$mapa.'_indice'] = $vals['ind_esp'];
                    $p['Mapa_'.$mapa.'_pes']    = $vals['pes'];
                    $feat['properties'] = $p;
                }
            }
            unset($feat);
        }

        return $json;
    }

    /**
     * Devuelve la ruta absoluta a un asset del tema activo.
     * $relative debe ser por ejemplo: 'assets/geojson/IESP_Municipis_2025.geojson'
     */
    private function themePath(string $relative): string
    {
        $theme = Theme::getActiveTheme();
        // themes/<theme>/...
        return base_path('themes/' . $theme->getDirName() . '/' . ltrim($relative, '/'));
    }

    /* =========================
       Panel del click (Municipio/Isla)
       ========================= */
    public function onGetPanelMunicipio()
    {
        $modo = post('modo') === 'islas' ? 'islas' : 'municipios';
        $id   = (int) post('id');      // id_municipality o id_island (según modo)
        $mapa = (int) post('mapa');    // PK en rw_impulsabalears_especializacion_sectors_balears

        if (!$id || !$mapa) {
            return ['payload' => ['error' => 'Faltan parámetros']];
        }

        // Helpers de valores
        $getInd   = fn($r) => (float) ($r->ind_esp ?? 0);
        $getInd22 = fn($r) => (float) ($r->ind_esp_2022 ?? 0);
        $getPes   = fn($r) => (float) ($r->pes ?? 0);
        $getPes22 = fn($r) => (float) ($r->pes_2022 ?? 0);

        // Descripción del sector/subsector por ID (texto BD)
        $sectorRow  = EspecializacionSectorBalear::find($mapa);
        $sectorDesc = $sectorRow ? trim((string)$sectorRow->description) : '—';

        // Carga por ID (sin nombres “a ojo”)
        if ($modo === 'islas') {
            $baseQ = EspecializacionDetailIsland::with(['island','sectorbal'])
                ->where('id_sectors_balear', $mapa);

            $row = (clone $baseQ)->where('id_island', $id)->first();
            if (!$row) return ['payload' => ['error' => 'Sin datos']];

            $nombre = $row->island->island ?? '—';
            $idOf   = fn($r) => (int)$r->id_island;
            $nameOf = fn($r) => $r->island->island ?? '—';
        } else {
            $baseQ = EspecializacionDetailMunicipality::with(['municipality','sectorbal'])
                ->where('id_sectors_balear', $mapa);

            $row = (clone $baseQ)->where('id_municipality', $id)->first();
            if (!$row) return ['payload' => ['error' => 'Sin datos']];

            $nombre = $row->municipality->municipality ?? '—';
            $idOf   = fn($r) => (int)$r->id_municipality;
            $nameOf = fn($r) => $r->municipality->municipality ?? '—';
        }

        // Dataset del mismo sector
        $all = $baseQ->get();

        // Ventana centrada (5 filas) para IND y PES
        $window = function ($collection, $valueFn, $idOf, $currentId) {
            $sorted = $collection->sortBy($valueFn)->values();
            $idx = $sorted->search(fn($r) => $idOf($r) === $currentId);
            if ($idx === false) $idx = 0;
            $start = max(0, min($idx - 2, max(0, count($sorted) - 5)));
            return $sorted->slice($start, 5)->values();
        };

        $listInd = $window($all, $getInd, $idOf, $id);
        $listPes = $window($all, $getPes, $idOf, $id);

        // Serializar a JSON plano (sin HTML)
        $payload = [
            'modo'   => $modo,
            'id'     => $id,
            'nombre' => $nombre,
            'sector' => $sectorDesc,
            'kpis'   => [
                'ind'      => $getInd($row),
                'ind_2022' => $getInd22($row),
                'pes'      => $getPes($row),
                'pes_2022' => $getPes22($row),
            ],
            'similares_ind' => $listInd->map(function($r) use ($id, $idOf, $nameOf, $getInd, $getInd22){
                return [
                    'id'       => $idOf($r),
                    'nombre'   => $nameOf($r),
                    'ind'      => $getInd($r),
                    'ind_2022' => $getInd22($r),
                    'self'     => $idOf($r) === $id,
                ];
            })->values()->toArray(),
            'similares_pes' => $listPes->map(function($r) use ($id, $idOf, $nameOf, $getPes, $getPes22){
                return [
                    'id'       => $idOf($r),
                    'nombre'   => $nameOf($r),
                    'pes'      => $getPes($r),
                    'pes_2022' => $getPes22($r),
                    'self'     => $idOf($r) === $id,
                ];
            })->values()->toArray(),
        ];

        return ['payload' => $payload];
    }
}
