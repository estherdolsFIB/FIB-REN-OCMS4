<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\EspecializacionIsland;
use Rw\Impulsabalears\Models\Ecosystem;
use Rw\Impulsabalears\Models\FocusDetail;
use Rw\Impulsabalears\Models\FocusActivity;
use Illuminate\Support\Facades\DB;

class Focus4Info extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name'        => 'Focus4 Info',
            'description' => 'Datos del grafo y de la tabla (cliente, sin AJAX)'
        ];
    }

    public function defineProperties()
    {
        return [
            'defaultTerritory' => [
                'title'   => 'Territorio por defecto',
                'type'    => 'string',
                'default' => '1',
            ],
        ];
    }

    public function onRun()
    {
        /* =========== Controles (botones/select) =========== */
        $this->page['territories']      = EspecializacionIsland::orderBy('id')->get(['id', 'island']);
        $this->page['ecosystems']       = Ecosystem::orderBy('description')->get(['id', 'description']);
        $this->page['defaultTerritory'] = (int) $this->property('defaultTerritory');

        /* =========== Filas válidas para grafo/tabla (eco+act) =========== 
           NOTA: aquí excluimos NULL/NULL porque son los totales del territorio.
        */
        $rows = FocusDetail::query()
            ->whereNotNull('ecosystem_id')
            ->whereNotNull('activity_id')
            ->whereNotNull('vab') // garantizamos que hay VAB para sumar
            ->select([
                'territory_id',
                'ecosystem_id',
                'activity_id',
                DB::raw('SUM(vab)  AS vab_sum'),
                DB::raw('SUM(ocup) AS ocup_sum'), // usamos ocup para las tablas
            ])
            ->groupBy('territory_id', 'ecosystem_id', 'activity_id')
            ->orderBy('territory_id')
            ->orderBy('ecosystem_id')
            ->orderBy('activity_id')
            ->get()
            ->map(function ($r) {
                return [
                    'territory_id' => (int) $r->territory_id,
                    'ecosystem_id' => (int) $r->ecosystem_id,
                    'activity_id'  => (int) $r->activity_id,
                    'vab_sum'      => (float) $r->vab_sum,
                    'ocup_sum'     => (float) $r->ocup_sum,
                ];
            });

        /* =========== Totales por territorio (fila agregada NULL/NULL) =========== 
           Esto alimenta el denominador correcto para “% VAB regional/insular”.
           Por si hubiera más de una fila por territorio, agrupamos y sumamos.
        */
        $territoryTotals = FocusDetail::query()
            ->whereNull('ecosystem_id')
            ->whereNull('activity_id')
            ->select([
                'territory_id',
                DB::raw('SUM(vab)  AS vab_total'),
                DB::raw('SUM(ocup) AS ocup_total'),
            ])
            ->groupBy('territory_id')
            ->orderBy('territory_id')
            ->get()
            ->mapWithKeys(function ($r) {
                return [
                    (int) $r->territory_id => [
                        'vab_total'  => (float) $r->vab_total,
                        'ocup_total' => (float) $r->ocup_total,
                    ],
                ];
            });

        /* =========== Info de actividades (horizontales + sector) =========== */
        $actInfo = FocusActivity::select('id', 'description', 'is_horizontal', 'sector')
            ->orderBy('id')
            ->get()
            ->keyBy('id')
            ->map(function ($a) {
                return [
                    'id'            => (int) $a->id,
                    'description'   => (string) ($a->description ?? ''),
                    'is_horizontal' => (int) ($a->is_horizontal ?? 0),
                    'sector'        => (string) ($a->sector ?? ''),
                ];
            });

        /* =========== Salida al front (JSON crudo) =========== */
        $this->page['rawRows']         = $rows->toJson(JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $this->page['territoryTotals'] = $territoryTotals->toJson(JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $this->page['actInfo']         = $actInfo->toJson(JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
