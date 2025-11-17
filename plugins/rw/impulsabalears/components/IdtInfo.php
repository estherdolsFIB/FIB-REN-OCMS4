<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\IdtSpainResult;
use Rw\Impulsabalears\Models\IdtRegion;
use Rw\Impulsabalears\Models\IdtDetail;

/**
 * IdtInfo Component
 */
class IdtInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'IdtInfo Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function calculateTendencia($current, $previous, $positiveClass, $negativeClass, $neutralClass) {
        $tendencia = $current - $previous;
        $semafor = $tendencia < 0 ? $negativeClass : ($tendencia > 0 ? $positiveClass : $neutralClass);
        return ['tendencia' => $tendencia, 'semafor' => $semafor];
    }

    public function onRun()
    {
        
        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();

        $this->page['activeLocale'] = $activeLocale;  

        /*** RESULTATS IDT ***/
        /*$results = IdtResult::orderBy('id', 'ASC')->get()->groupBy('level');

        $idt = $results[0] ?? collect();
        $dimensions = $results[1] ?? collect();
        $pilars = $results[2] ?? collect();
        $indicadors = $results[3] ?? collect();

            // Calcular para IDT
        if ($idt->isNotEmpty()) {
            //$idt[0] = $idt[0]->toArray(); // Convertir el objeto a array

            // Calcular tendencias y semáforos para cada variable
            $idt[0]['position_tendencia'] = $idt[0]["current_position"] - $idt[0]["previous_position"];
            $idt[0]['position_semafor'] = $idt[0]['position_tendencia'] < 0 ? "c-icg-legend__orange" : ($idt[0]['position_tendencia'] > 0 ? "c-icg-legend__black" : "c-icg-legend__grey");

            $idt[0]['score_tendencia'] = $idt[0]["current_score"] - $idt[0]["previous_score"];
            $idt[0]['score_semafor'] = $idt[0]['score_tendencia'] < 0 ? "c-icg-legend__black" : ($idt[0]['score_tendencia'] > 0 ? "c-icg-legend__orange" : "c-icg-legend__grey");

            $idt[0]['performance_tendencia'] = $idt[0]["current_performance"] - $idt[0]["previous_performance"];
            $idt[0]['performance_semafor'] = $idt[0]['performance_tendencia'] < 0 ? "c-icg-legend__black" : ($idt[0]['performance_tendencia'] > 0 ? "c-icg-legend__orange" : "c-icg-legend__grey");

            $idt[0]['distance_tendencia'] = $idt[0]["current_distance"] - $idt[0]["previous_distance"];
            $idt[0]['distance_semafor'] = $idt[0]['distance_tendencia'] < 0 ? "c-icg-legend__black" : ($idt[0]['distance_tendencia'] > 0 ? "c-icg-legend__orange" : "c-icg-legend__grey");

            //$idt[0] = collect($idt[0]); // Convertir de vuelta a colección
        }

        
        $dimensions[0]["num_roma"] = "I";
        $dimensions[1]["num_roma"] = "II";
        $dimensions[2]["num_roma"] = "III";
        $dimensions[3]["num_roma"] = "IV";
        $dimensions[4]["num_roma"] = "V";
        // Calcular para pilars
        foreach ($pilars as $pilar) {
            $pilar["position_tendencia"] = $pilar["current_position"] - $pilar["previous_position"];
            $pilar["position_semafor"] = $pilar["position_tendencia"] < 0 ? "c-icg-legend__orange" : ($pilar["position_tendencia"] > 0 ? "c-icg-legend__black" : "c-icg-legend__grey");

            $pilar["score_tendencia"] = $pilar["current_score"] - $pilar["previous_score"];
            $pilar["score_semafor"] = $pilar["score_tendencia"] < 0 ? "c-icg-legend__black" : ($pilar["score_tendencia"] > 0 ? "c-icg-legend__orange" : "c-icg-legend__grey");

            $pilar["performance_tendencia"] = $pilar["current_performance"] - $pilar["previous_performance"];
            $pilar["performance_semafor"] = $pilar["performance_tendencia"] < 0 ? "c-icg-legend__black" : ($pilar["performance_tendencia"] > 0 ? "c-icg-legend__orange" : "c-icg-legend__grey");

            $pilar["distance_tendencia"] = $pilar["current_distance"] - $pilar["previous_distance"];
            $pilar["distance_semafor"] = $pilar["distance_tendencia"] < 0 ? "c-icg-legend__black" : ($pilar["distance_tendencia"] > 0 ? "c-icg-legend__orange" : "c-icg-legend__grey");
        }

        // Calcular un único semáforo para indicadors
        foreach ($indicadors as $ind) {
            $ind["position_tendencia"] = $ind["current_position"] - $ind["previous_position"];
            $ind["position_semafor"] = $ind["position_tendencia"] < 0 ? "c-icg-legend__orange" : ($ind["position_tendencia"] > 0 ? "c-icg-legend__black" : "c-icg-legend__grey");
        }*/

        //regions d'Espanya
        $regionsEspanya = IdtRegion::where('country_code', 'ES')->orderby('region')->get();
        $results = IdtSpainResult::where('nuts','ES53')->orderBy('id', 'ASC')->get()->groupBy('level');

        $idt = $results[0] ?? collect();
        $dimensions = $results[1] ?? collect();
        $pilars = $results[2] ?? collect();
        $indicadors = $results[3] ?? collect();

            // Calcular para IDT
        if ($idt->isNotEmpty()) {
            //$idt[0] = $idt[0]->toArray(); // Convertir el objeto a array

            // Calcular tendencias y semáforos para cada variable
            $idt[0]['position_tendencia'] = $idt[0]["current_position"] - $idt[0]["previous_position"];
            $idt[0]['position_semafor'] = $idt[0]['position_tendencia'] < 0 ? "c-icg-legend__orange" : ($idt[0]['position_tendencia'] > 0 ? "c-icg-legend__black" : "c-icg-legend__grey");

            $idt[0]['score_tendencia'] = $idt[0]["current_score"] - $idt[0]["previous_score"];
            $idt[0]['score_semafor'] = $idt[0]['score_tendencia'] < 0 ? "c-icg-legend__black" : ($idt[0]['score_tendencia'] > 0 ? "c-icg-legend__orange" : "c-icg-legend__grey");

            $idt[0]['performance_tendencia'] = $idt[0]["current_performance"] - $idt[0]["previous_performance"];
            $idt[0]['performance_semafor'] = $idt[0]['performance_tendencia'] < 0 ? "c-icg-legend__black" : ($idt[0]['performance_tendencia'] > 0 ? "c-icg-legend__orange" : "c-icg-legend__grey");

            $idt[0]['distance_tendencia'] = $idt[0]["current_distance"] - $idt[0]["previous_distance"];
            $idt[0]['distance_semafor'] = $idt[0]['distance_tendencia'] < 0 ? "c-icg-legend__black" : ($idt[0]['distance_tendencia'] > 0 ? "c-icg-legend__orange" : "c-icg-legend__grey");

            //$idt[0] = collect($idt[0]); // Convertir de vuelta a colección
        }

        
        $dimensions[0]["num_roma"] = "I";
        $dimensions[1]["num_roma"] = "II";
        $dimensions[2]["num_roma"] = "III";
        $dimensions[3]["num_roma"] = "IV";
        $dimensions[4]["num_roma"] = "V";
        // Calcular para pilars
        foreach ($pilars as $pilar) {
            $pilar["position_tendencia"] = $pilar["current_position"] - $pilar["previous_position"];
            $pilar["position_semafor"] = $pilar["position_tendencia"] < 0 ? "c-icg-legend__orange" : ($pilar["position_tendencia"] > 0 ? "c-icg-legend__black" : "c-icg-legend__grey");

            $pilar["score_tendencia"] = $pilar["current_score"] - $pilar["previous_score"];
            $pilar["score_semafor"] = $pilar["score_tendencia"] < 0 ? "c-icg-legend__black" : ($pilar["score_tendencia"] > 0 ? "c-icg-legend__orange" : "c-icg-legend__grey");

            $pilar["performance_tendencia"] = $pilar["current_performance"] - $pilar["previous_performance"];
            $pilar["performance_semafor"] = $pilar["performance_tendencia"] < 0 ? "c-icg-legend__black" : ($pilar["performance_tendencia"] > 0 ? "c-icg-legend__orange" : "c-icg-legend__grey");

            $pilar["distance_tendencia"] = $pilar["current_distance"] - $pilar["previous_distance"];
            $pilar["distance_semafor"] = $pilar["distance_tendencia"] < 0 ? "c-icg-legend__black" : ($pilar["distance_tendencia"] > 0 ? "c-icg-legend__orange" : "c-icg-legend__grey");
        }

        // Calcular un único semáforo para indicadors
        foreach ($indicadors as $ind) {
            $ind["position_tendencia"] = $ind["current_position"] - $ind["previous_position"];
            $ind["position_semafor"] = $ind["position_tendencia"] < 0 ? "c-icg-legend__orange" : ($ind["position_tendencia"] > 0 ? "c-icg-legend__black" : "c-icg-legend__grey");
        }
      
        $this->page['idt'] = $idt;
        $this->page['dimensions'] = $dimensions;
        $this->page['pilars'] = $pilars;
        //dd($pilars);
        $this->page['indicadors'] = $indicadors;
        $this->page['regionsEspanya'] = $regionsEspanya;

        //RANKING
        //per defecte carregam la info general, després amb el filtre canviarem el contingut de la variable.
        $rankingIDT = IdtDetail::where('code_IDT', 'IDT')->whereNotNull('current_position')->get();
        foreach ($rankingIDT as $r){
            $r["position_tendencia"] = ($r["current_position"] - $r["previous_position"])*-1;
            $r["score_tendencia"] = ($r["current_score"] - $r["previous_score"]);
        }

        $this->page['rankingIDT'] = $rankingIDT;  
        $this->page['bgColor'] ="--color-primary";
        $this->page['title'] =$rankingIDT[0]["desc_idt"];
        
    }

    public function onUpdateRankingData()
    {
        
        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();

        $this->page['activeLocale'] = $activeLocale; 

        $code = post('id'); // Obtener el ID del botón clicado

        // Obtén los datos filtrados según el ID
        $rankingIDT = IdtDetail::where('code_IDT', $code)->whereNotNull('current_position')->get();
        foreach ($rankingIDT as $r){
            $r["position_tendencia"] = ($r["current_position"] - $r["previous_position"])*-1;
            $r["score_tendencia"] = ($r["current_score"] - $r["previous_score"]);
        }

        // Obtén el título dinámico de la tabla
        $tableTitle = $rankingIDT[0]["desc_idt"];
        $bgcolor = "--color-primary";
        if ($rankingIDT[0]["level"]==2) $bgcolor = "--color-secondary";

        // Renderiza partials para actualizar cabecera y cuerpo
        return [
            '#DTrankingIDT thead' => $this->renderPartial('Aplicacions/IDT/rankingTableHeader', ['title' => $tableTitle, 'bgcolor' => $bgcolor]),
            '#DTrankingIDT tbody' => $this->renderPartial('Aplicacions/IDT/rankingTableBody', ['rankingIDT' => $rankingIDT])
        ];
    }

    public function onUpdateSpainData()
    {
        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();

        $this->page['activeLocale'] = $activeLocale; 

        $regio = post('nuts'); // Obtenim la regió seleccionada
        
        $results = IdtSpainResult::where('nuts',$regio)->orderBy('id', 'ASC')->get()->groupBy('level');

        $idt = $results[0] ?? collect();
        $dimensions = $results[1] ?? collect();
        $pilars = $results[2] ?? collect();
        $indicadors = $results[3] ?? collect();

        if ($idt->isNotEmpty()) {
            //$idt[0] = $idt[0]->toArray(); // Convertir el objeto a array

            // Calcular tendencias y semáforos para cada variable
            $idt[0]['position_tendencia'] = $idt[0]["current_position"] - $idt[0]["previous_position"];
            $idt[0]['position_semafor'] = $idt[0]['position_tendencia'] < 0 ? "c-icg-legend__orange" : ($idt[0]['position_tendencia'] > 0 ? "c-icg-legend__black" : "c-icg-legend__grey");

            $idt[0]['score_tendencia'] = $idt[0]["current_score"] - $idt[0]["previous_score"];
            $idt[0]['score_semafor'] = $idt[0]['score_tendencia'] < 0 ? "c-icg-legend__black" : ($idt[0]['score_tendencia'] > 0 ? "c-icg-legend__orange" : "c-icg-legend__grey");

            $idt[0]['performance_tendencia'] = $idt[0]["current_performance"] - $idt[0]["previous_performance"];
            $idt[0]['performance_semafor'] = $idt[0]['performance_tendencia'] < 0 ? "c-icg-legend__black" : ($idt[0]['performance_tendencia'] > 0 ? "c-icg-legend__orange" : "c-icg-legend__grey");

            $idt[0]['distance_tendencia'] = $idt[0]["current_distance"] - $idt[0]["previous_distance"];
            $idt[0]['distance_semafor'] = $idt[0]['distance_tendencia'] < 0 ? "c-icg-legend__black" : ($idt[0]['distance_tendencia'] > 0 ? "c-icg-legend__orange" : "c-icg-legend__grey");

            //$idt[0] = collect($idt[0]); // Convertir de vuelta a colección
        }

        
        $dimensions[0]["num_roma"] = "I";
        $dimensions[1]["num_roma"] = "II";
        $dimensions[2]["num_roma"] = "III";
        $dimensions[3]["num_roma"] = "IV";
        $dimensions[4]["num_roma"] = "V";
        // Calcular para pilars
        foreach ($pilars as $pilar) {
            $pilar["position_tendencia"] = $pilar["current_position"] - $pilar["previous_position"];
            $pilar["position_semafor"] = $pilar["position_tendencia"] < 0 ? "c-icg-legend__orange" : ($pilar["position_tendencia"] > 0 ? "c-icg-legend__black" : "c-icg-legend__grey");

            $pilar["score_tendencia"] = $pilar["current_score"] - $pilar["previous_score"];
            $pilar["score_semafor"] = $pilar["score_tendencia"] < 0 ? "c-icg-legend__black" : ($pilar["score_tendencia"] > 0 ? "c-icg-legend__orange" : "c-icg-legend__grey");

            $pilar["performance_tendencia"] = $pilar["current_performance"] - $pilar["previous_performance"];
            $pilar["performance_semafor"] = $pilar["performance_tendencia"] < 0 ? "c-icg-legend__black" : ($pilar["performance_tendencia"] > 0 ? "c-icg-legend__orange" : "c-icg-legend__grey");

            $pilar["distance_tendencia"] = $pilar["current_distance"] - $pilar["previous_distance"];
            $pilar["distance_semafor"] = $pilar["distance_tendencia"] < 0 ? "c-icg-legend__black" : ($pilar["distance_tendencia"] > 0 ? "c-icg-legend__orange" : "c-icg-legend__grey");
        }

        // Calcular un único semáforo para indicadors
        foreach ($indicadors as $ind) {
            $ind["position_tendencia"] = $ind["current_position"] - $ind["previous_position"];
            $ind["position_semafor"] = $ind["position_tendencia"] < 0 ? "c-icg-legend__orange" : ($ind["position_tendencia"] > 0 ? "c-icg-legend__black" : "c-icg-legend__grey");
        }

        $html = $this->renderPartial('Aplicacions/IDT/spainResultsDetail', [
                'idt' => $idt,
                'dimensions' => $dimensions,
                'pilars' => $pilars,
                'indicadors' => $indicadors,
            ]);

        if (!$html) {
            dd('El partial no ha generat contingut'); // Per comprovar problemes amb el partial
        }

        return [
            '#spainResultsDetail' => $html,
        ];
    }
}
