<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\IcgResult;
use Rw\Impulsabalears\Models\IcgsResult;


/**
 * Icgsresultsinfo Component
 */
class IcgsResultsInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'IcgsResultsInfo Component',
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
        /* valors de la taula ICG per fer la comparativa */
        $icg = IcgResult::where('level',0)->orderBy('id', 'ASC')->get();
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


        $this->page['icg'] = $icg;
        $this->page['icgs'] = $icgs;
        $this->page['subindexsICGS'] = $subindexs;
        $this->page['pilarsICGS'] = $pilars;
        $this->page['indicadorsICGS'] = $indicadors;

        $this->page['activeLocale'] = $activeLocale;    
    }
}
