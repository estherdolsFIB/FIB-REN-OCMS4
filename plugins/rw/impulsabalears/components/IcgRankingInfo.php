<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\IcgRanking;
use Rw\Impulsabalears\Models\IcgsRanking;
use Input;

/**
 * IcgRankingInfo Component
 */
class IcgRankingInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'IcgRankingInfo Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }    

    public function searcharray($value, $key, $array) {
        foreach ($array as $k => $val) {
            if ($val[$key] == $value) {
                return $k;
            }
        }
        return null;
     }

    public function onRun()
    {
        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();

        $rankingInfoICG = IcgRanking::where('code_icg','ICG')->get();
        $rankingInfoS1 = IcgRanking::where('code_icg','S1')->get();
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
        $rankingInfoP11 = IcgRanking::where('code_icg','P11')->get();

        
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
        foreach ($rankingInfoS1 as $r){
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
        }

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
        $this->page['rankingS1'] = $rankingInfoS1;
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
        $this->page['rankingSS'] = $rankingInfoICGSS;

        /* descripcions */
        $this->page["desc_icg"] = $desc_icg;
        $this->page["desc_s"] = $desc_s;
        $this->page["desc_p"] = $desc_p;
        $this->page["desc_icgs"] = $desc_icgs;
        $this->page["desc_ss"] = $desc_ss;
    }

    public function onFilterICG() {
        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();
        $filtroICGR = Input::get('icg_filters');
        
        if ($filtroICGR==""){
            $filtroICGR="ICG";
        }

       // dd($filtro);
        $rankingInfo = IcgRanking::where('code_icg', '=',$filtroICGR)->get();
        //dd(IcgRanking::where('code_icg',  $filtroICGR)->toSql());
         foreach ($rankingInfo as $r){
             $r["position_tendencia"] = ($r["current_position"] - $r["previous_position"])*-1;
             $r["score_tendencia"] = ($r["current_score"] - $r["previous_score"]);
         }
       // $rama = post('selector_rama');
        //$branch = RenPinballDetail::where('id', $rama)->First();
        //dd($branch);
        
        //$this->page['selected_branch'] = $branch;
        $this->page['activeLocale'] = $activeLocale;
        $this->page['rankingInfo'] = $rankingInfo;
    }
}
