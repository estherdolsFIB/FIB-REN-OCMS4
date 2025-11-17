<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Cms\Classes\Theme;
use Rw\Impulsabalears\Models\EspecializacionRegionUE;
use Rw\Impulsabalears\Models\EspecializacionDetailUE;
use Rw\Impulsabalears\Models\EspecializacionSectorUE;
use Rw\Impulsabalears\Models\EspecializacionDetailIE;
use Rw\Impulsabalears\Models\EspecializacionCountry;
use Rw\Impulsabalears\Models\Ecosystem;

class EspecializacionInterregionalInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name'        => 'EspecializacionInterregionalInfo',
            'description' => 'Sectores/Subsectores + mapa UE (Regiones/Países) + panel'
        ];
    }

    public function onRun()
    {
        $this->page['sectoresPrincipalesUE'] = $this->getSectoresPrincipales();
        $this->page['modoUE'] = 'regiones'; // por defecto
    }

    /* =========================
       Sectores / Subsectores
       ========================= */
    public function getSectoresPrincipales()
    {
        // Filas de sector (sin subsector) limitadas a los 4 sectores por ID (1..4)
        $sectores = EspecializacionSectorUE::whereNull('id_subsector')
            ->whereIn('id_sector', [1, 2, 3, 4])
            ->orderBy('id_sector')
            ->get();

        foreach ($sectores as $s) {
            $full = trim((string) $s->des);
            $s->full_description  = $full;                      // texto largo desde BD
            $s->short_description = $this->shortFromText($full); // corto derivado del largo
        }
        return $sectores;
    }

    /** Devuelve el texto anterior a la primera coma / punto medio / guion (nombre corto). */
    private function shortFromText(?string $text): string
    {
        $t = trim((string)$text);
        if ($t === '') return '—';
        // separadores: coma, punto medio, guion corto, en-dash
        $parts = preg_split('/\s*,\s*|\s*·\s*|\s*-\s*|\s*–\s*/u', $t, 2);
        return trim($parts[0] ?? $t);
    }

    public function onGetSubsectores()
    {
        $sectorParam = post('sector_id');
        if ($sectorParam === null || $sectorParam === '') {
            return ['payload' => ['subsectores' => []]];
        }

        // Puede venir el código de sector (1..4) o el id de una fila; resolvemos a id_sector (1..4)
        $sectorCode = (int) $sectorParam;
        if (!in_array($sectorCode, [1, 2, 3, 4], true)) {
            $row = EspecializacionSectorUE::find($sectorParam);
            if ($row && $row->id_sector) $sectorCode = (int) $row->id_sector;
        }

        $subsectores = EspecializacionSectorUE::query()
            ->where('id_sector', $sectorCode)
            ->whereNotNull('id_subsector')
            ->where('id_subsector', '<>', '')
            ->orderBy('id_subsector')
            ->get(['id', 'id_sector', 'id_subsector', 'des', 'section']);

        $items = [];
        foreach ($subsectores as $sub) {
            $full = trim((string) ($sub->des ?? ''));
            $items[] = [
                'id'                => (int) $sub->id,           // PK real (el que usas como mapa)
                'id_sector'         => (int) $sub->id_sector,    // 1..4
                'id_subsector'      => (string) $sub->id_subsector,
                'section'           => trim((string) $sub->section), // A, B, C...
                'full_description'  => $full,
                'short_description' => $this->shortFromText($full),

                // Alias para compatibilidad con el front antiguo (hover)
                'description'       => $full,
            ];
        }

        return ['payload' => ['subsectores' => $items]];
    }

    /* =========================
       Ecosistemas (para modo países)
       ========================= */
    public function onGetEcosistemas()
    {
        $rows = Ecosystem::orderBy('id')->get(['id', 'description']);
        $items = [];
        foreach ($rows as $r) {
            $items[] = [
                'id'          => (int) $r->id,                  // coincide con id_sector_ue en IE (por tu diseño)
                'description' => trim((string) $r->description)
            ];
        }
        return ['payload' => ['ecosistemas' => $items]];
    }

    /* =========================
       Modo mapa (regiones | paises)
       ========================= */
    public function onChangeModo()
    {
        $modo = post('modo') === 'paises' ? 'paises' : 'regiones';
        $this->page['modoUE'] = $modo;
        return [];
    }

    /* =========================
       GeoJSON enriquecido
       ========================= */
    public function onGetGeojson()
    {
        $modo = post('modo') === 'paises' ? 'paises' : 'regiones';
        $mapa = (int) post('mapa');

        if (!$mapa) {
            return \Response::make(json_encode(['error' => 'Parámetro "mapa" requerido']), 400, ['Content-Type' => 'application/json']);
        }

        try {
            $geo = ($modo === 'paises')
                ? $this->buildEnrichedGeojsonIE($mapa)
                : $this->buildEnrichedGeojsonUE($mapa);

            return \Response::make(json_encode($geo, JSON_UNESCAPED_UNICODE), 200, ['Content-Type' => 'application/json']);
        } catch (\Throwable $e) {
            return \Response::make(json_encode(['error' => $e->getMessage()]), 500, ['Content-Type' => 'application/json']);
        }
    }

    /**
     * UE Regiones (NUTS)
     * $mapa: **PK** del registro de EspecializacionSectorUE (sector o subsector).
     * En EspecializacionDetailUE, el campo `id_sector_ue` referencia ese PK.
     */
    private function buildEnrichedGeojsonUE(int $mapa): array
    {
        $basePath = $this->themePath('assets/geojson/IESP_Europa_2025.geojson');
        if (!is_file($basePath)) {
            throw new \RuntimeException('No se encuentra el GeoJSON base UE: ' . $basePath);
        }

        $json = json_decode(file_get_contents($basePath), true);
        if (!is_array($json) || !isset($json['features']) || !is_array($json['features'])) {
            throw new \RuntimeException('GeoJSON UE inválido.');
        }

        // Todo por ID (sin nombres)
        $rows = EspecializacionDetailUE::with('region')
            ->where('id_sector_ue', $mapa)
            ->get();

        $byNuts = [];
        foreach ($rows as $r) {
            $nuts = (string) $r->nuts;
            $byNuts[$nuts] = [
                'nombre'       => trim((string) optional($r->region)->region) ?: $nuts,
                'ind_esp'      => (float) ($r->ind_esp ?? 0),
                'ind_esp_2022' => (float) ($r->ind_esp_2022 ?? 0),
                'pes'          => (float) ($r->pes ?? 0),
                'pes_2022'     => (float) ($r->pes_2022 ?? 0),
            ];
        }

        foreach ($json['features'] as &$feat) {
            $p = $feat['properties'] ?? [];
            $nuts = $p['nuts'] ?? $p['NUTS'] ?? $p['NUTS_ID'] ?? null;

            if ($nuts && isset($byNuts[$nuts])) {
                $vals = $byNuts[$nuts];

                $p['ind_esp']       = $vals['ind_esp'];
                $p['ind_esp_2022']  = $vals['ind_esp_2022'];
                $p['pes']           = $vals['pes'];
                $p['pes_2022']      = $vals['pes_2022'];

                // nombres (compatibilidad con front)
                $p['nombre']    = $vals['nombre'];
                $p['label']     = $vals['nombre'];
                $p['name']      = $vals['nombre'];
                $p['title']     = $vals['nombre'];
                $p['NUTS_NAME'] = $vals['nombre'];
            }

            $feat['properties'] = $p;
        }
        unset($feat);

        return $json;
    }

    /**
     * UE Países (IE)
     * $mapa: **PK** del ecosistema (según tu modelo IE), que coincide con `id_sector_ue` en IE.
     */
    private function buildEnrichedGeojsonIE(int $mapa): array
    {
        $basePath = $this->themePath('assets/geojson/IESP_EcosystemsUE_2025.geojson');
        if (!is_file($basePath)) {
            throw new \RuntimeException('No se encuentra el GeoJSON base IE: ' . $basePath);
        }

        $json = json_decode(file_get_contents($basePath), true);
        if (!is_array($json) || !isset($json['features']) || !is_array($json['features'])) {
            throw new \RuntimeException('GeoJSON IE inválido.');
        }

        $rows = EspecializacionDetailIE::where('id_sector_ue', $mapa)->get();
        $countries = EspecializacionCountry::all()->keyBy(fn($c) => (string) $c->nuts);

        $byCode = [];
        foreach ($rows as $r) {
            $code = (string) $r->nuts; // BE, BG, ES, ...
            $byCode[$code] = [
                'nombre'       => trim((string) ($countries[$code]->desc ?? $code)),
                'ind_esp'      => (float) ($r->ind_esp ?? 0),
                'ind_esp_2022' => (float) ($r->ind_esp_2022 ?? 0),
                'pes'          => (float) ($r->pes ?? 0),
                'pes_2022'     => (float) ($r->pes_2022 ?? 0),
            ];
        }

        foreach ($json['features'] as &$feat) {
            $p = $feat['properties'] ?? [];
            // acepta varias claves de código país
            $code = $p['nuts'] ?? $p['NUTS'] ?? $p['NUTS_ID'] ?? $p['ISO2'] ?? $p['iso2'] ?? $p['id'] ?? null;

            if ($code && isset($byCode[$code])) {
                $vals = $byCode[$code];

                $p['ind_esp']       = $vals['ind_esp'];
                $p['ind_esp_2022']  = $vals['ind_esp_2022'];
                $p['pes']           = $vals['pes'];
                $p['pes_2022']      = $vals['pes_2022'];

                $p['nombre'] = $vals['nombre'];
                $p['label']  = $vals['nombre'];
                $p['name']   = $vals['nombre'];
                $p['title']  = $vals['nombre'];
            }

            $feat['properties'] = $p;
        }
        unset($feat);

        return $json;
    }

    /** Ruta absoluta a un asset del tema activo. */
    private function themePath(string $relative): string
    {
        $theme = Theme::getActiveTheme();
        return base_path('themes/' . $theme->getDirName() . '/' . ltrim($relative, '/'));
    }

    /* =========================
       Panel (Región o País)
       ========================= */
   public function onGetPanel()
{
    $modo = post('modo') === 'paises' ? 'paises' : 'regiones';
    $id   = (string) post('id');   // NUTS (región) o ISO2/NUTS (país)
    $mapa = (int) post('mapa');    // **PK** en sectores_ue (regiones) o ecosistema (países)

    if (!$id || !$mapa) {
        return ['payload' => ['error' => 'Faltan parámetros']];
    }

    // Helpers
    $getInd   = fn($r) => (float) ($r->ind_esp ?? 0);
    $getInd22 = fn($r) => (float) ($r->ind_esp_2022 ?? 0);
    $getPes   = fn($r) => (float) ($r->pes ?? 0);
    $getPes22 = fn($r) => (float) ($r->pes_2022 ?? 0);

    // Subtítulo desde BD
    if ($modo === 'paises') {
        $ecoRow     = Ecosystem::find($mapa);
        $sectorDesc = $ecoRow ? trim((string) $ecoRow->description) : '—';
    } else {
        $sectorRow  = EspecializacionSectorUE::find($mapa);
        $sectorDesc = $sectorRow ? trim((string) $sectorRow->des) : '—';
    }

    $indEs = null;
    $indEs2022 = null;
    $nombre = '';

    if ($modo === 'paises') {
        // === MODO PAÍSES ===
        $baseQ = EspecializacionDetailIE::where('id_sector_ue', $mapa);
        $row = (clone $baseQ)->where('nuts', $id)->first();
        if (!$row) return ['payload' => ['error' => 'Sin datos']];

        $country = EspecializacionCountry::where('nuts', $id)->first();
        $nombre  = $country->desc ?? $id;

        // funciones locales necesarias más adelante
        $idOf   = fn($r) => (string) $r->nuts;
        $nameOf = function ($r) {
            $c = EspecializacionCountry::where('nuts', (string) $r->nuts)->first();
            return $c->desc ?? (string) $r->nuts;
        };

        // --- Caso Baleares ---
        if (in_array($id, ['ES', 'ES0', 'ES00', 'ESP', 'ES53'], true)) {
    $rowEsp = \Rw\Impulsabalears\Models\EspecializacionDetailIE::where('id_sector_ue', $mapa)
        ->where('nuts', 'ES53')
        ->first();
    if ($rowEsp) {
        $indEs = (float) ($rowEsp->ind_esp_es_2022 ?? 0);
        $indEs2022 = $indEs;
    }
} else {
            // --- España (referencia normal) ---
            $spainCodes = ['ES', 'ES0', 'ES00', 'ESP'];
            $rowES = (clone $baseQ)->whereIn('nuts', $spainCodes)->first();
            if (!$rowES) {
                $esCodes = \Rw\Impulsabalears\Models\EspecializacionCountry::whereIn('desc', ['España', 'Spain'])->pluck('nuts');
                if ($esCodes && $esCodes->count()) {
                    $rowES = (clone $baseQ)->whereIn('nuts', $esCodes)->first();
                }
            }
            $indEs = $rowES ? (float) ($rowES->ind_esp ?? 0) : null;
            $indEs2022 = $rowES ? (float) ($rowES->ind_esp_2022 ?? 0) : null;
        }

        $all = $baseQ->get();

    } else {
        // === MODO REGIONES ===
        $baseQ = EspecializacionDetailUE::with('region')->where('id_sector_ue', $mapa);
        $row = (clone $baseQ)->where('nuts', $id)->first();
        if (!$row) return ['payload' => ['error' => 'Sin datos']];

        $nombre = $row->region->region ?? $id;

        $idOf   = fn($r) => (string) $r->nuts;
        $nameOf = fn($r) => $r->region->region ?? (string) $r->nuts;

        $all = $baseQ->get();
    }

    // === Ventana centrada (5 filas) ===
    $window = function ($collection, $valueFn, $idOf, $currentId) {
        $sorted = $collection->sortBy($valueFn)->values();
        $idx = $sorted->search(fn($r) => $idOf($r) === $currentId);
        if ($idx === false) $idx = 0;
        $start = max(0, min($idx - 2, max(0, count($sorted) - 5)));
        return $sorted->slice($start, 5)->values();
    };

    $listInd = $window($all, $getInd, $idOf, $id);
    $listPes = $window($all, $getPes, $idOf, $id);

    // === Payload final ===
    $payload = [
        'modo'   => $modo,
        'id'     => $id,
        'nombre' => $nombre,
        'sector' => $sectorDesc,
        'kpis'   => [
            'ind'         => $getInd($row),
            'ind_2022'    => $getInd22($row),
            'ind_es'      => $indEs,
            'ind_es_2022' => $indEs2022,
            'pes'         => $getPes($row),
            'pes_2022'    => $getPes22($row),
        ],
        'similares_ind' => $listInd->map(function ($r) use ($id, $idOf, $nameOf, $getInd, $getInd22) {
            return [
                'id'       => $idOf($r),
                'nombre'   => $nameOf($r),
                'ind'      => $getInd($r),
                'ind_2022' => $getInd22($r),
                'self'     => $idOf($r) === $id,
            ];
        })->values()->toArray(),
        'similares_pes' => $listPes->map(function ($r) use ($id, $idOf, $nameOf, $getPes, $getPes22) {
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
