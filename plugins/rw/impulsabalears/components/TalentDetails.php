<?php namespace Rw\Impulsabalears\Components;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\TalentShortage;
use Rw\Impulsabalears\Models\TalentSankey;
use Rw\Impulsabalears\Models\TalentMismatch;
use Rw\Impulsabalears\Models\TalentSankeyDetail;

use Cms\Classes\ComponentBase;
use Input;

/**
 * TalentDetail Component
 */
class TalentDetails extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'talentDetails Component',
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

        $this->page['activeLocale'] = $activeLocale;  

        /*** DADES ESCASSETAT ***/
        $talentShortage = TalentShortage::orderBy('id', 'ASC')->get();
        //GRAFIC
        $talentOferta = $talentShortage->where('type',0)->toArray();
        $talentDemanda = $talentShortage->where('type',1)->toArray();

        $dadesOferta = array();//array_column($talentOferta,'year1_total');
        $dadesDemanda = array();//array_column($talentDemanda,'year1_total');

        foreach ($talentOferta as $o){
            array_push($dadesOferta,floatval($o['year1_total']));  
        }

        foreach ($talentDemanda as $o){
            array_push($dadesDemanda,floatval($o['year1_total']));  
        }
        //dd($dadesOferta);
        //dd($dadesOferta);
        $this->page["talentGOferta"] = $dadesOferta;
        $this->page["talentGDemanda"] = $dadesDemanda;
       // dd($talentSMitja);

        $this->page["talentShortage"] = $talentShortage;
        $this->page["talentYear"] = 1;


        //DADES INADEQUACIÓ
        $talentSankeys = TalentSankey::get();
        $talentSelect0 = $talentSankeys->where('level',0)->toArray();
        $talentSelect1 = $talentSankeys->where('level',1)->toArray();
        $talentSelect2 = $talentSankeys->where('level',2)->toArray();
        $talentSelect3 = $talentSankeys->where('level',3)->toArray();
        $this->page["talentSankeySelect0"]=$talentSelect0;
        $this->page["talentSankeySelect1"]=$talentSelect1;
        $this->page["talentSankeySelect2"]=$talentSelect2;
        $this->page["talentSankeySelect3"]=$talentSelect3;

        $talentMismatches = TalentMismatch::where('sankey_id',11)->get();
        $this->page["mismatchSankey"]=$talentMismatches;
        $this->page["numSankeys"]=1;
        
        /*
        [
            ['Bajo','Baja', 51564, 10],
            ['Bajo','Baja', 51564, 10],
        ]
        */
        $sankeyData = TalentSankeyDetail::where('sankey_id',11)->get();

       //$temp = $sankeyData[0]["demand"];
        //dd($sankeyData[0]["offerTable"]["desc"]);
        $node = array();
        $array_complet = array();
        foreach ($sankeyData as $r){
            $r["valueInt"] = round($r["value"],0);
        }
       //dd($sankeyData);
        $sumOffers = array();
        $sumDemands = array();
        array_push($sumOffers,$sankeyData->where('offer',0)->sum('valueInt'),$sankeyData->where('offer',1)->sum('valueInt'),$sankeyData->where('offer',2)->sum('valueInt'));
        array_push($sumDemands, $sankeyData->where('demand',0)->sum('valueInt'),$sankeyData->where('demand',1)->sum('valueInt'),$sankeyData->where('demand',2)->sum('valueInt'));
        //dd($sumOffers);
        $totalOferta = array_sum($sumOffers);
        $totalDemanda = array_sum($sumDemands);
        $node = array();
        $array_complet = array();
        foreach ($sankeyData as $r){

            array_push($node,$r["offerTable"]["desc"],$r["demandTable"]["desc"],round($r["value"]),round($sumOffers[$r["offer"]]),round($sumDemands[$r["demand"]]));
            array_push($array_complet, $node);
            $node = array();
        }
        //dd(array_values($array_complet));

        $this->page["sankeyNodes1"]= array_values($array_complet);
        $this->page["totalOferta1"]= $totalOferta;
        $this->page["totalDemanda1"]= $totalDemanda;

        $this->page["sankeyNodes2"]= array_values($array_complet);
        $this->page["totalOferta2"]= $totalOferta;
        $this->page["totalDemanda2"]= $totalDemanda;

        $this->page["sankeyNodes3"]= array_values($array_complet);
        $this->page["totalOferta3"]= $totalOferta;
        $this->page["totalDemanda3"]= $totalDemanda;

        //DADES GRÀFIC EVOLUCIÓ TEMPORAL

        $tempOver = array();
        array_push($tempOver, $talentMismatches[0]["year5_over"], $talentMismatches[0]["year4_over"], $talentMismatches[0]["year3_over"], $talentMismatches[0]["year2_over"], $talentMismatches[0]["year1_over"]);
        $tempUnder = array();
        array_push($tempUnder, $talentMismatches[0]["year5_under"], $talentMismatches[0]["year4_under"], $talentMismatches[0]["year3_under"], $talentMismatches[0]["year2_under"], $talentMismatches[0]["year1_under"]);
        $tempTotal = array();
        array_push($tempTotal, $talentMismatches[0]["year5_total"], $talentMismatches[0]["year4_total"], $talentMismatches[0]["year3_total"], $talentMismatches[0]["year2_total"], $talentMismatches[0]["year1_total"]);

        $this->page["mismatches1_1"] = $tempTotal;
        $this->page["mismatches1_2"] = $tempUnder;
        $this->page["mismatches1_3"] = $tempOver;

        $this->page["mismatches2_1"] = $tempTotal;
        $this->page["mismatches2_2"] = $tempUnder;
        $this->page["mismatches2_3"] = $tempOver;

        $this->page["mismatches3_1"] = $tempTotal;
        $this->page["mismatches3_2"] = $tempUnder;
        $this->page["mismatches3_3"] = $tempOver;

    }

    public function onFilter(){
        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();
        $any = Input::get('talent_years');

        $talentShortage = TalentShortage::orderBy('id', 'ASC')->get();
        //GRAFIC
        $talentOferta = $talentShortage->where('type',0)->toArray();
        $talentDemanda = $talentShortage->where('type',1)->toArray();

        $dadesOferta = array();//array_column($talentOferta,'year1_total');
        $dadesDemanda = array();//array_column($talentDemanda,'year1_total');

        foreach ($talentOferta as $o){
            array_push($dadesOferta,floatval($o['year'.$any.'_total']));  
        }

        foreach ($talentDemanda as $o){
            array_push($dadesDemanda,floatval($o['year'.$any.'_total']));  
        }
        //dd($dadesOferta);
        //dd($dadesOferta);
        $this->page["talentGOferta"] = $dadesOferta;
        $this->page["talentGDemanda"] = $dadesDemanda;
        $this->page["talentYear"] = $any;
        $this->page["talentShortage"] = $talentShortage;
    }


    public function onFilterSankey(){
        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();
        $sankey = Input::get('selectorSankey');

        $talentMismatches = TalentMismatch::where('sankey_id',$sankey)->get();

        $num_sankeys=$talentMismatches->count();

        $this->page["mismatchSankey"]=$talentMismatches;
        $this->page["numSankeys"]=$num_sankeys;

        $sankeyData = TalentSankeyDetail::where('sankey_id',$sankey)->get();
       //$temp = $sankeyData[0]["demand"];
        //dd($sankeyData[0]["offerTable"]["desc"]);
        $sankeyData1 = array();
        $sankeyData2 = array();
        $sankeyData3 = array();
        $sankeyData1 = $sankeyData->where('num_sankey',0);
        //dd($sankeyData1);
        if ($num_sankeys>1){
            $sankeyData2 = $sankeyData->where('num_sankey',1);
        }
        if ($num_sankeys>2){
            $sankeyData3 = $sankeyData->where('num_sankey',2);
        }

        $sumOffers1 = array();
        $sumDemands1 = array();
        array_push($sumOffers1,$sankeyData1->where('offer',0)->sum('value'),$sankeyData1->where('offer',1)->sum('value'),$sankeyData1->where('offer',2)->sum('value'));
        array_push($sumDemands1, $sankeyData1->where('demand',0)->sum('value'),$sankeyData1->where('demand',1)->sum('value'),$sankeyData1->where('demand',2)->sum('value'));
        
        $totalOferta1 = array_sum($sumOffers1);
        $totalDemanda1 = array_sum($sumDemands1);
        $node = array();
        $array_complet1 = array();
        foreach ($sankeyData1 as $r){

            array_push($node,$r["offerTable"]["desc"],$r["demandTable"]["desc"],round($r["value"]),round($sumOffers1[$r["offer"]]),round($sumDemands1[$r["demand"]]));
            array_push($array_complet1, $node);
            $node = array();
        }

        //SANKEY 2
        $sumOffers2 = array();
        $sumDemands2 = array();

        if ($num_sankeys==1){
            $array_complet2=$array_complet1;
            $totalOferta2 = $totalOferta1;
            $totalDemanda2 = $totalDemanda1;
        }else{
            array_push($sumOffers2,$sankeyData2->where('offer',0)->sum('value'),$sankeyData2->where('offer',1)->sum('value'),$sankeyData2->where('offer',2)->sum('value'));
            array_push($sumDemands2, $sankeyData2->where('demand',0)->sum('value'),$sankeyData2->where('demand',1)->sum('value'),$sankeyData2->where('demand',2)->sum('value'));
            
            $totalOferta2 = array_sum($sumOffers2);
            $totalDemanda2 = array_sum($sumDemands2);
            $node = array();
            $array_complet2 = array();
            foreach ($sankeyData2 as $r){
    
                array_push($node,$r["offerTable"]["desc"],$r["demandTable"]["desc"],round($r["value"]),round($sumOffers2[$r["offer"]]),round($sumDemands2[$r["demand"]]));
                array_push($array_complet2, $node);
                $node = array();
            }

        }
        if ($num_sankeys<3){
            $array_complet3=$array_complet1;
            $totalOferta3 = $totalOferta1;
            $totalDemanda3 = $totalDemanda1;
        }else{
            //SANKEY 3
            $sumOffers3 = array();
            $sumDemands3 = array();
            array_push($sumOffers3,$sankeyData3->where('offer',0)->sum('value'),$sankeyData3->where('offer',1)->sum('value'),$sankeyData3->where('offer',2)->sum('value'));
            array_push($sumDemands3, $sankeyData3->where('demand',0)->sum('value'),$sankeyData3->where('demand',1)->sum('value'),$sankeyData3->where('demand',2)->sum('value'));
            
            $totalOferta3 = array_sum($sumOffers3);
            $totalDemanda3 = array_sum($sumDemands3);
            $node = array();
            $array_complet3 = array();
            foreach ($sankeyData3 as $r){

                array_push($node,$r["offerTable"]["desc"],$r["demandTable"]["desc"],round($r["value"]),round($sumOffers3[$r["offer"]]),round($sumDemands3[$r["demand"]]));
                array_push($array_complet3, $node);
                $node = array();
            }
        }

        //dd(array_values($array_complet));

        $this->page["sankeyNodes1"]= array_values($array_complet1);
        $this->page["totalOferta1"]= $totalOferta1;
        $this->page["totalDemanda1"]= $totalDemanda1;

        $this->page["sankeyNodes2"]= array_values($array_complet2);
        $this->page["totalOferta2"]= $totalOferta2;
        $this->page["totalDemanda2"]= $totalDemanda2;

        $this->page["sankeyNodes3"]= array_values($array_complet3);
        $this->page["totalOferta3"]= $totalOferta3;
        $this->page["totalDemanda3"]= $totalDemanda3;


        //DADES GRÀFIC EVOLUCIÓ TEMPORAL

        $tempOver = array();
        array_push($tempOver, $talentMismatches[0]["year5_over"], $talentMismatches[0]["year4_over"], $talentMismatches[0]["year3_over"], $talentMismatches[0]["year2_over"], $talentMismatches[0]["year1_over"]);
        $tempUnder = array();
        array_push($tempUnder, $talentMismatches[0]["year5_under"], $talentMismatches[0]["year4_under"], $talentMismatches[0]["year3_under"], $talentMismatches[0]["year2_under"], $talentMismatches[0]["year1_under"]);
        $tempTotal = array();
        array_push($tempTotal, $talentMismatches[0]["year5_total"], $talentMismatches[0]["year4_total"], $talentMismatches[0]["year3_total"], $talentMismatches[0]["year2_total"], $talentMismatches[0]["year1_total"]);

        $tempOver2 = array();
        $tempUnder2 = array();
        $tempTotal2 = array();

        if ($num_sankeys==1){
            $tempOver2 = $tempOver;
            $tempUnder2 = $tempUnder;
            $tempTotal2 = $tempTotal;
        }else{
            array_push($tempOver2, $talentMismatches[1]["year5_over"], $talentMismatches[1]["year4_over"], $talentMismatches[1]["year3_over"], $talentMismatches[1]["year2_over"], $talentMismatches[1]["year1_over"]);

            array_push($tempUnder2, $talentMismatches[1]["year5_under"], $talentMismatches[1]["year4_under"], $talentMismatches[1]["year3_under"], $talentMismatches[1]["year2_under"], $talentMismatches[1]["year1_under"]);

            array_push($tempTotal2, $talentMismatches[1]["year5_total"], $talentMismatches[1]["year4_total"], $talentMismatches[1]["year3_total"], $talentMismatches[1]["year2_total"], $talentMismatches[1]["year1_total"]);
        }

        $tempOver3 = array();
        $tempUnder3 = array();
        $tempTotal3 = array();

        if ($num_sankeys<3){
             $tempOver3 = $tempOver;
            $tempUnder3 = $tempUnder;
            $tempTotal3 = $tempTotal;
        }else{
            array_push($tempOver3, $talentMismatches[2]["year5_over"], $talentMismatches[2]["year4_over"], $talentMismatches[2]["year3_over"], $talentMismatches[2]["year2_over"], $talentMismatches[2]["year1_over"]);

            array_push($tempUnder3, $talentMismatches[2]["year5_under"], $talentMismatches[2]["year4_under"], $talentMismatches[2]["year3_under"], $talentMismatches[2]["year2_under"], $talentMismatches[2]["year1_under"]);

            array_push($tempTotal3, $talentMismatches[2]["year5_total"], $talentMismatches[2]["year4_total"], $talentMismatches[2]["year3_total"], $talentMismatches[2]["year2_total"], $talentMismatches[2]["year1_total"]);
        }
        $this->page["mismatches1_1"] = $tempTotal;
        $this->page["mismatches1_2"] = $tempUnder;
        $this->page["mismatches1_3"] = $tempOver;

        $this->page["mismatches2_1"] = $tempTotal2;
        $this->page["mismatches2_2"] = $tempUnder2;
        $this->page["mismatches2_3"] = $tempOver2;

        $this->page["mismatches3_1"] = $tempTotal3;
        $this->page["mismatches3_2"] = $tempUnder3;
        $this->page["mismatches3_3"] = $tempOver3;
        
    }
}
