<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\IcgResult;

/**
 * IcgResultsInfo Component
 */
class IcgResultsInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'IcgResultsInfo Component',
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

        $icg = IcgResult::where('level',0)->orderBy('id', 'ASC')->get();
        $subindexs = IcgResult::where('level',1)->orderBy('id', 'ASC')->get();
        $pilars = IcgResult::where('level',2)->orderBy('id', 'ASC')->get();
        $indicadors = IcgResult::where('level',3)->orderBy('id', 'ASC')->get();
        /* calculs tendència i color semàfor */
        $icg[0]["position_tendencia"] = $icg[0]["current_position"] - $icg[0]["previous_position"];
        $icg[0]["position_semafor"] = ($icg[0]["position_tendencia"] < 0 ? "c-icg-legend__orange" : ($icg[0]["position_tendencia"]>0 ? "c-icg-legend__black" : "c-icg-legend__grey"));
        $icg[0]["score_tendencia"] = $icg[0]["current_score"] - $icg[0]["previous_score"];
        $icg[0]["score_semafor"] = ($icg[0]["score_tendencia"] < 0 ? "c-icg-legend__black" : ($icg[0]["score_tendencia"]>0 ? "c-icg-legend__orange" : "c-icg-legend__grey"));
        $icg[0]["performance_tendencia"] = $icg[0]["current_performance"] - $icg[0]["previous_performance"];
        $icg[0]["performance_semafor"] = ($icg[0]["performance_tendencia"] < 0 ? "c-icg-legend__black" : ($icg[0]["performance_tendencia"]>0 ? "c-icg-legend__orange" : "c-icg-legend__grey"));
        $icg[0]["distance_tendencia"] = $icg[0]["current_distance"] - $icg[0]["previous_distance"];
        $icg[0]["distance_semafor"] = ($icg[0]["distance_tendencia"] < 0 ? "c-icg-legend__black" : ($icg[0]["distance_tendencia"]>0 ? "c-icg-legend__orange" : "c-icg-legend__grey"));

        foreach ($subindexs as $subindex){
            $subindex["position_tendencia"] = $subindex["current_position"] - $subindex["previous_position"];
            $subindex["position_semafor"] = ($subindex["position_tendencia"] < 0 ? "c-icg-legend__orange" : ($subindex["position_tendencia"]>0 ? "c-icg-legend__black" : "c-icg-legend__grey"));
            $subindex["score_tendencia"] = $subindex["current_score"] - $subindex["previous_score"];
            $subindex["score_semafor"] = ($subindex["score_tendencia"] < 0 ? "c-icg-legend__black" : ($subindex["score_tendencia"]>0 ? "c-icg-legend__orange" : "c-icg-legend__grey"));
            $subindex["performance_tendencia"] = $subindex["current_performance"] - $subindex["previous_performance"];
            $subindex["performance_semafor"] = ($subindex["performance_tendencia"] < 0 ? "c-icg-legend__black" : ($subindex["performance_tendencia"]>0 ? "c-icg-legend__orange" : "c-icg-legend__grey"));
            $subindex["distance_tendencia"] = $subindex["current_distance"] - $subindex["previous_distance"];
            $subindex["distance_semafor"] = ($subindex["distance_tendencia"] < 0 ? "c-icg-legend__black" : ($subindex["distance_tendencia"]>0 ? "c-icg-legend__orange" : "c-icg-legend__grey"));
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
        $this->page['subindexs'] = $subindexs;
        $this->page['pilars'] = $pilars;
        $this->page['indicadors'] = $indicadors;

        $this->page['activeLocale'] = $activeLocale;    
    }
}
