<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\IcgResult;
use Rw\Impulsabalears\Models\IcgsResult;
use Rw\Impulsabalears\Models\IcgRadarChart;
use Rw\Impulsabalears\Models\IcgRegion;
use Rw\Impulsabalears\Models\IcgSet;
use Rw\Impulsabalears\Models\IcgRanking;
use Rw\Impulsabalears\Models\IcgsRanking;

/**
 * IcgCompletInfo Component
 */
class IcgCompletInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'IcgCompletInfo Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }
    
    public function onRun()
    {
        
        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();
        $this->page['bgcolor'] = "--color-primary";
        $this->page['activeLocale'] = $activeLocale;  

        /*** RESULTATS ICG ***/
        $results = IcgResult::orderBy('id', 'ASC')->get()->groupBy('level');

        $icg = $results[0] ?? collect();
        $subindexs = $results[1] ?? collect();
        $pilars = $results[2] ?? collect();
        $indicadors = $results[3] ?? collect();

            // Calcular para IDT
        if ($icg->isNotEmpty()) {
            //$icg[0] = $icg[0]->toArray(); // Convertir el objeto a array

            // Calcular tendencias y semáforos para cada variable
            $icg[0]['position_tendencia'] = $icg[0]["current_position"] - $icg[0]["previous_position"];
            $icg[0]['position_semafor'] = $icg[0]['position_tendencia'] < 0 ? "c-icg-legend__orange" : ($icg[0]['position_tendencia'] > 0 ? "c-icg-legend__black" : "c-icg-legend__grey");

            $icg[0]['score_tendencia'] = $icg[0]["current_score"] - $icg[0]["previous_score"];
            $icg[0]['score_semafor'] = $icg[0]['score_tendencia'] < 0 ? "c-icg-legend__black" : ($icg[0]['score_tendencia'] > 0 ? "c-icg-legend__orange" : "c-icg-legend__grey");

            $icg[0]['performance_tendencia'] = $icg[0]["current_performance"] - $icg[0]["previous_performance"];
            $icg[0]['performance_semafor'] = $icg[0]['performance_tendencia'] < 0 ? "c-icg-legend__black" : ($icg[0]['performance_tendencia'] > 0 ? "c-icg-legend__orange" : "c-icg-legend__grey");

            $icg[0]['distance_tendencia'] = $icg[0]["current_distance"] - $icg[0]["previous_distance"];
            $icg[0]['distance_semafor'] = $icg[0]['distance_tendencia'] < 0 ? "c-icg-legend__black" : ($icg[0]['distance_tendencia'] > 0 ? "c-icg-legend__orange" : "c-icg-legend__grey");

            //$icg[0] = collect($icg[0]); // Convertir de vuelta a colección
        }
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

        $this->page['icg'] = $icg;
        $this->page['subindexs'] = $subindexs;
        $this->page['pilars'] = $pilars;
        $this->page['indicadors'] = $indicadors;
        
        
        /*** RESULTATS ICG+S ***/
        $icgs = IcgsResult::where('level',0)->orderBy('id', 'ASC')->get();

        $subindexs = IcgsResult::where('level',1)->orderBy('id', 'ASC')->get();
        $pilars = IcgsResult::where('level',2)->orderBy('id', 'ASC')->get();
        $indicadors = IcgsResult::where('level',3)->orderBy('id', 'ASC')->get();
        /* calculs tendència i color semàfor */
        
        $icgs[0]["position_tendencia"] = $icgs[0]["current_position"] - $icgs[0]["previous_position"];
        $icgs[0]["icg_tendencia"] = ($icgs[0]["current_position"] - $icg[0]["current_position"])*-1;
        $icgs[0]["position_semafor"] = ($icgs[0]["position_tendencia"] < 0 ? "c-icg-legend__orange" : ($icgs[0]["position_tendencia"]>0 ? "c-icg-legend__black" : "c-icg-legend__grey"));
        $icgs[0]["position_semafor_icg"] = (($icg[0]["current_position"] - $icgs[0]["current_position"])> 0 ? "c-icg-legend__orange" : (($icg[0]["current_position"] - $icgs[0]["current_position"])<0 ? "c-icg-legend__black" : "c-icg-legend__grey"));
        
        $icgs[0]["score_tendencia"] = $icgs[0]["current_score"] - $icgs[0]["previous_score"];
        $icgs[0]["score_semafor"] = ($icgs[0]["score_tendencia"] < 0 ? "c-icg-legend__black" : ($icgs[0]["score_tendencia"]>0 ? "c-icg-legend__orange" : "c-icg-legend__grey")); 
        $icgs[0]["score_semafor_icg"] = (($icg[0]["current_score"] - $icgs[0]["current_score"])< 0 ? "c-icg-legend__orange" : (($icg[0]["current_score"] - $icgs[0]["current_score"])>0 ? "c-icg-legend__black" : "c-icg-legend__grey"));

        $icgs[0]["performance_tendencia"] = $icgs[0]["current_performance"] - $icgs[0]["previous_performance"];
        $icgs[0]["performance_semafor"] = ($icgs[0]["performance_tendencia"] < 0 ? "c-icg-legend__black" : ($icgs[0]["performance_tendencia"]>0 ? "c-icg-legend__orange" : "c-icg-legend__grey"));
        $icgs[0]["performance_semafor_icg"] = (($icg[0]["current_performance"] - $icgs[0]["current_performance"])< 0 ? "c-icg-legend__orange" : (($icg[0]["current_performance"] - $icgs[0]["current_performance"])>0 ? "c-icg-legend__black" : "c-icg-legend__grey"));

        $icgs[0]["distance_tendencia"] = $icgs[0]["current_distance"] - $icgs[0]["previous_distance"];
        $icgs[0]["distance_semafor"] = ($icgs[0]["distance_tendencia"] < 0 ? "c-icg-legend__black" : ($icgs[0]["distance_tendencia"]>0 ? "c-icg-legend__orange" : "c-icg-legend__grey"));
        $icgs[0]["distance_semafor_icg"] = (($icg[0]["current_distance"] - $icgs[0]["current_distance"])< 0 ? "c-icg-legend__orange" : (($icg[0]["current_distance"] - $icgs[0]["current_distance"])>0 ? "c-icg-legend__black" : "c-icg-legend__grey"));

        foreach ($subindexs as $subindex){
            $subindex["position_tendencia"] = $subindex["current_position"] - $subindex["previous_position"];
            $subindex["icg_tendencia"] = ($subindex["current_position"] - $icg[0]["current_position"])*-1;
            $subindex["position_semafor"] = ($subindex["position_tendencia"] < 0 ? "c-icg-legend__orange" : ($subindex["position_tendencia"]>0 ? "c-icg-legend__black" : "c-icg-legend__grey"));
            $subindex["position_semafor_icg"] = (($icg[0]["current_position"] - $subindex["current_position"])> 0 ? "c-icg-legend__orange" : (($icg[0]["current_position"] - $subindex["current_position"])<0 ? "c-icg-legend__black" : "c-icg-legend__grey"));

            $subindex["score_tendencia"] = $subindex["current_score"] - $subindex["previous_score"];
            $subindex["score_semafor"] = ($subindex["score_tendencia"] < 0 ? "c-icg-legend__black" : ($subindex["score_tendencia"]>0 ? "c-icg-legend__orange" : "c-icg-legend__grey"));
            $subindex["score_semafor_icg"] = (($icg[0]["current_score"] - $subindex["current_score"])< 0 ? "c-icg-legend__orange" : (($icg[0]["current_score"] - $subindex["current_score"])>0 ? "c-icg-legend__black" : "c-icg-legend__grey"));

            $subindex["performance_tendencia"] = $subindex["current_performance"] - $subindex["previous_performance"];
            $subindex["performance_semafor"] = ($subindex["performance_tendencia"] < 0 ? "c-icg-legend__black" : ($subindex["performance_tendencia"]>0 ? "c-icg-legend__orange" : "c-icg-legend__grey"));
            $subindex["performance_semafor_icg"] = (($icg[0]["current_performance"] - $subindex["current_performance"])< 0 ? "c-icg-legend__orange" : (($icg[0]["current_performance"] - $subindex["current_performance"])>0 ? "c-icg-legend__black" : "c-icg-legend__grey"));

            $subindex["distance_tendencia"] = $subindex["current_distance"] - $subindex["previous_distance"];
            $subindex["distance_semafor"] = ($subindex["distance_tendencia"] < 0 ? "c-icg-legend__black" : ($subindex["distance_tendencia"]>0 ? "c-icg-legend__orange" : "c-icg-legend__grey"));
            $subindex["distance_semafor_icg"] = (($icg[0]["current_distance"] - $subindex["current_distance"])< 0 ? "c-icg-legend__orange" : (($icg[0]["current_distance"] - $subindex["current_distance"])>0 ? "c-icg-legend__black" : "c-icg-legend__grey"));
        }
        
        foreach ($pilars as $pilar){
            $pilar["position_tendencia"] = $pilar["current_position"] - $pilar["previous_position"];
            $pilar["position_semafor"] = ($pilar["position_tendencia"] < 0 ? "c-icg-legend__orange" : ($pilar["position_tendencia"]>0 ? "c-icg-legend__black" : "c-icg-legend__grey"));
            $pilar["score_tendencia"] = $pilar["current_score"] - $pilar["previous_score"];
            $pilar["score_semafor"] = ($pilar["score_tendencia"] < 0 ? "c-icg-legend__black" : ($pilar["score_tendencia"]>0 ? "c-icg-legend__orange" : "c-icg-legend__grey"));
            $pilar["performance_tendencia"] = $pilar["current_performance"] - $pilar["previous_performance"];
            $pilar["performance_semafor"] = ($pilar["performance_tendencia"] < 0 ? "c-icg-legend__black" : ($pilar["performance_tendencia"]>0 ? "c-icg-legend__orange" : "c-icg-legend__grey"));
            $pilar["distance_tendencia"] = $pilar["current_distance"] - $pilar["previous_distance"];
            $pilar["distance_semafor"] = ($pilar["distance_tendencia"] < 0 ? "c-icg-legend__black" : ($pilar["distance_tendencia"]>0 ? "c-icg-legend__orange" : "c-icg-legend__grey"));
        }

        foreach ($indicadors as $ind){
            $ind["position_tendencia"] = $ind["current_position"] - $ind["previous_position"];
            $ind["position_semafor"] = ($ind["position_tendencia"] < 0 ? "c-icg-legend__orange" : ($ind["position_tendencia"]>0 ? "c-icg-legend__black" : "c-icg-legend__grey"));
        }

        $this->page['icgs'] = $icgs;
        $this->page['subindexsICGS'] = $subindexs;
        $this->page['pilarsICGS'] = $pilars;
        $this->page['indicadorsICGS'] = $indicadors;


        /*** RANKING ***/
       $rankingInfoICG = IcgRanking::where('code_icg','ICG')->get();

     /*    $rankingInfoS1 = IcgRanking::where('code_icg','S1')->get();
        $rankingInfoS2 = IcgRanking::where('code_icg','S2')->get();
        $rankingInfoS3 = IcgRanking::where('code_icg','S3')->get();
        $rankingInfoP1 = IcgRanking::where('code_icg','P1')->get();
        $rankingInfoP2 = IcgRanking::where('code_icg','P2')->get();
        $rankingInfoP3 = IcgRanking::where('code_icg','P3')->get();
        $rankingInfoP4 = IcgRanking::where('code_icg','P4')->get();
        $rankingInfoP5 = IcgRanking::where('code_icg','P5')->get();
        $rankingInfoP6 = IcgRanking::where('code_icg','P6')->get();
        $rankingInfoP7 = IcgRanking::where('code_icg','P7')->get();
        $rankingInfoP8 = IcgRanking::where('code_icg','P8')->get();
        $rankingInfoP9 = IcgRanking::where('code_icg','P9')->get();
        $rankingInfoP10 = IcgRanking::where('code_icg','P10')->get();
        $rankingInfoP11 = IcgRanking::where('code_icg','P11')->get();*/


        //$rankingInfoICGS = IcgsRanking::where('level','0')->get();
        /** dades ICG+S **/
        $rankingInfoICGS = IcgsRanking::join('rw_impulsabalears_icg_rankings', function ($join) {
                $join->on('rw_impulsabalears_icg_rankings.nuts', '=', 'rw_impulsabalears_icgs_rankings.nuts')
                    ->where('rw_impulsabalears_icg_rankings.level', 0);
            })->where('rw_impulsabalears_icgs_rankings.level',0)->select('rw_impulsabalears_icgs_rankings.*', 'rw_impulsabalears_icg_rankings.current_position as position_ICG')->get();
        /*dd(IcgsRanking::join('rw_impulsabalears_icg_rankings', function ($join) {
            $join->on('rw_impulsabalears_icg_rankings.nuts', '=', 'rw_impulsabalears_icgs_rankings.nuts')
                ->where('rw_impulsabalears_icg_rankings.level', 0);
        })->where('rw_impulsabalears_icgs_rankings.level',0)->select('rw_impulsabalears_icgs_rankings.*', 'rw_impulsabalears_icg_rankings.current_position as position_ICG')->toSql());*/
            $rankingInfoICGSA = IcgsRanking::join('rw_impulsabalears_icg_rankings', function ($join) {
                    $join->on('rw_impulsabalears_icg_rankings.nuts', '=', 'rw_impulsabalears_icgs_rankings.nuts')
                        ->where('rw_impulsabalears_icg_rankings.level', 0);
                })->where('rw_impulsabalears_icgs_rankings.code_icg','ICGSA')->select('rw_impulsabalears_icgs_rankings.*', 'rw_impulsabalears_icg_rankings.current_position as position_ICG')->get();
            $rankingInfoICGSS = IcgsRanking::join('rw_impulsabalears_icg_rankings', function ($join) {
                    $join->on('rw_impulsabalears_icg_rankings.nuts', '=', 'rw_impulsabalears_icgs_rankings.nuts')
                        ->where('rw_impulsabalears_icg_rankings.level', 0);
                })->where('rw_impulsabalears_icgs_rankings.code_icg','ICGSS')->select('rw_impulsabalears_icgs_rankings.*', 'rw_impulsabalears_icg_rankings.current_position as position_ICG')->get();
       // dd($rankingInfo[0]["icgregion"]["region"]);
        foreach ($rankingInfoICG as $r){
            $r["position_tendencia"] = ($r["current_position"] - $r["previous_position"])*-1;
            $r["score_tendencia"] = ($r["current_score"] - $r["previous_score"]);
        }
        /*foreach ($rankingInfoS1 as $r){
            $r["position_tendencia"] = ($r["current_position"] - $r["previous_position"])*-1;
            $r["score_tendencia"] = ($r["current_score"] - $r["previous_score"]);
        }
        foreach ($rankingInfoS2 as $r){
            $r["position_tendencia"] = ($r["current_position"] - $r["previous_position"])*-1;
            $r["score_tendencia"] = ($r["current_score"] - $r["previous_score"]);
        }
        foreach ($rankingInfoS3 as $r){
            $r["position_tendencia"] = ($r["current_position"] - $r["previous_position"])*-1;
            $r["score_tendencia"] = ($r["current_score"] - $r["previous_score"]);
        }
        foreach ($rankingInfoP1 as $r){
            $r["position_tendencia"] = ($r["current_position"] - $r["previous_position"])*-1;
            $r["score_tendencia"] = ($r["current_score"] - $r["previous_score"]);
        }
        foreach ($rankingInfoP2 as $r){
            $r["position_tendencia"] = ($r["current_position"] - $r["previous_position"])*-1;
            $r["score_tendencia"] = ($r["current_score"] - $r["previous_score"]);
        }
        foreach ($rankingInfoP3 as $r){
            $r["position_tendencia"] = ($r["current_position"] - $r["previous_position"])*-1;
            $r["score_tendencia"] = ($r["current_score"] - $r["previous_score"]);
        }
        foreach ($rankingInfoP4 as $r){
            $r["position_tendencia"] = ($r["current_position"] - $r["previous_position"])*-1;
            $r["score_tendencia"] = ($r["current_score"] - $r["previous_score"]);
        }
        foreach ($rankingInfoP5 as $r){
            $r["position_tendencia"] = ($r["current_position"] - $r["previous_position"])*-1;
            $r["score_tendencia"] = ($r["current_score"] - $r["previous_score"]);
        }
        foreach ($rankingInfoP6 as $r){
            $r["position_tendencia"] = ($r["current_position"] - $r["previous_position"])*-1;
            $r["score_tendencia"] = ($r["current_score"] - $r["previous_score"]);
        }
        foreach ($rankingInfoP7 as $r){
            $r["position_tendencia"] = ($r["current_position"] - $r["previous_position"])*-1;
            $r["score_tendencia"] = ($r["current_score"] - $r["previous_score"]);
        }
        foreach ($rankingInfoP8 as $r){
            $r["position_tendencia"] = ($r["current_position"] - $r["previous_position"])*-1;
            $r["score_tendencia"] = ($r["current_score"] - $r["previous_score"]);
        }
        foreach ($rankingInfoP9 as $r){
            $r["position_tendencia"] = ($r["current_position"] - $r["previous_position"])*-1;
            $r["score_tendencia"] = ($r["current_score"] - $r["previous_score"]);
        }
        foreach ($rankingInfoP10 as $r){
            $r["position_tendencia"] = ($r["current_position"] - $r["previous_position"])*-1;
            $r["score_tendencia"] = ($r["current_score"] - $r["previous_score"]);
        }
        foreach ($rankingInfoP11 as $r){
            $r["position_tendencia"] = ($r["current_position"] - $r["previous_position"])*-1;
            $r["score_tendencia"] = ($r["current_score"] - $r["previous_score"]);
        }

        foreach ($rankingInfoICGS as $r){
            $r["position_tendencia"] = ($r["current_position"] - $r["previous_position"])*-1;
            $r["ICG_dif"] = ($r["position_ICG"] - $r["current_position"]);
        }

        foreach ($rankingInfoICGSS as $r){
            $r["position_tendencia"] = ($r["current_position"] - $r["previous_position"])*-1;
            $r["ICG_dif"] = ($r["position_ICG"] - $r["current_position"]);
        }

        foreach ($rankingInfoICGSA as $r){
            $r["position_tendencia"] = ($r["current_position"] - $r["previous_position"])*-1;
            $r["ICG_dif"] = ($r["position_ICG"] - $r["current_position"]);
        }*/

        //dd($rankingInfoICGS[0]);

        $selector_icg_s = ["I","II","III"];
        $selector_icgs = ["<sub>S</sub>","<sub>A</sub>"];
        $this->page['selector_icg_s'] = $selector_icg_s;
        $this->page['selector_icgs'] = $selector_icgs;

        $desc_icg = array(
            "es" => array("ICG · Índice de competitividad global"),
            "ca" => array("ICG · Índex de competitivitat global")
        );

        $desc_s = array(
            "es" => array("Subíndice I · Requerimientos básicos", "Subíndice II · Impulsores de la eficiencia", "Subíndice III · Impulsores de la innovación"),
            "ca" => array("Subíndex I · Requeriments bàsics", "Subíndex II · Impulsors de l'eficiència", "Subíndex III · Impulsors de la innovació")
        );

        $desc_p = array(
            "es" => array("Pilar 1 · Instituciones", "Pilar 2 · Estabilidad macroeconómica", "Pilar 3 · Infraestructuras", "Pilar 4 · Salud", "Pilar 5 · Educación básica", "Pilar 6 · Educación superior", "Pilar 7 · Eficiencia del mercado de trabajo", "Pilar 8 · Tamaño del mercado", "Pilar 9 · Preparación tecnológica", "Pilar 10 · Sofisticación empresarial", "Pilar 11 · Capacidad innovadora"),
            "ca" => array("Pilar 1 · Institucions", "Pilar 2 · Estabilitat macroeconòmica", "Pilar 3 · Infraestructures", "Pilar 4 · Salut", "Pilar 5 · Educació bàsica", "Pilar 6 · Educació superior", "Pilar 7 · Eficiència del mercat de treball", "Pilar 8 · Mida del mercat", "Pilar 9 · Preparació tecnològica", "Pilar 10 · Sofisticació empresarial", "Pilar 11 · Capacitat innovadora")
        );

        $desc_icgs = array(
            "es" => array("ICG+S · Índice de competitividad global ajustado por sostenibilidad"),
            "ca" => array("ICG+S · Índex de competitivitat global ajustat per sostenibilitat")
        );

        $desc_ss = array(
            "es" => array("Índice de competitividad global ajustado por sostenibilidad ambiental", "Índice de competitividad global ajustado por sostenibilidad social"),
            "ca" => array("Índex de competitivitat global ajustat per sostenibilitat ambiental", "Índex de competitivitat global ajustat per sostenibilitat social")
        );
        $this->page['activeLocale'] = $activeLocale;

        $this->page['rankingICG'] = $rankingInfoICG;

        /*$this->page['rankingS1'] = $rankingInfoS1;
        $this->page['rankingS2'] = $rankingInfoS2;
        $this->page['rankingS3'] = $rankingInfoS3;
        $this->page['rankingP1'] = $rankingInfoP1;
        $this->page['rankingP2'] = $rankingInfoP2;
        $this->page['rankingP3'] = $rankingInfoP3;
        $this->page['rankingP4'] = $rankingInfoP4;
        $this->page['rankingP5'] = $rankingInfoP5;
        $this->page['rankingP6'] = $rankingInfoP6;
        $this->page['rankingP7'] = $rankingInfoP7;
        $this->page['rankingP8'] = $rankingInfoP8;
        $this->page['rankingP9'] = $rankingInfoP9;
        $this->page['rankingP10'] = $rankingInfoP10;
        $this->page['rankingP11'] = $rankingInfoP11;
        $this->page['rankingICGS'] = $rankingInfoICGS;
        $this->page['rankingSA'] = $rankingInfoICGSA;
        $this->page['rankingSS'] = $rankingInfoICGSS;*/

        /* descripcions */
        $this->page["desc_icg"] = $desc_icg;
        $this->page["desc_s"] = $desc_s;
        $this->page["desc_p"] = $desc_p;
        $this->page["desc_icgs"] = $desc_icgs;
        $this->page["desc_ss"] = $desc_ss;
        $this->page['title'] = $rankingInfoICG[0]["desc_icg"];
    }
    public function onUpdateRankingPrueba()
    {
        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();
        $this->page['activeLocale'] = $activeLocale;
    
        $param = post('id'); // Obtener el ID del botón clicado
    
        if (!$param) {
            return ['error' => 'ID no proporcionado.'];
        }
    
        // Determinar la tabla correcta según el ID
        if (strpos($param, 'ICG+S') !== false || strpos($param, 'ICGSA') !== false || strpos($param, 'ICGSS') !== false) {
            // Buscar en la tabla de rankings sostenibles
            $rankingICG = IcgsRanking::select()->where('code_ICG', $param)->whereNotNull('current_position')->get();
        } else {
            // Buscar en la tabla principal
            $rankingICG = IcgRanking::select()->where('code_ICG', $param)->whereNotNull('current_position')->get();
        }
    
        // Verifica si la consulta devolvió datos
        if ($rankingICG->isEmpty()) {
            return ['error' => 'No se encontraron datos para el ID: ' . $param];
        }
    
        foreach ($rankingICG as $r) {
            $r->position_tendencia = ($r->current_position - $r->previous_position) * -1;
            $r->score_tendencia = ($r->current_score - $r->previous_score);
        }
    
        // Obtén el título dinámico de la tabla
        $tableTitle = $rankingICG[0]->desc_icg;
        $bgcolor = "--color-primary";
        if ($rankingICG[0]->level == 2) {
            $bgcolor = "--color-secondary";
        } else if ($rankingICG[0]->level == 1) {
            $bgcolor = "--color-text";
        }
    
        // Renderiza partials para actualizar cabecera y cuerpo
        return [
            '#DTrankingICG thead' => $this->renderPartial('Aplicacions/ICG/rankingTableHeader', ['title' => $tableTitle, 'bgcolor' => $bgcolor]),
            '#DTrankingICG tbody' => $this->renderPartial('Aplicacions/ICG/rankingTableBody', ['rankingICG' => $rankingICG])
        ];
    }
    
    
}
