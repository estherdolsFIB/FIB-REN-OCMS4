<?php namespace Rw\Impulsabalears\Components;
use RainLab\Translate\Classes\Translator;

use Cms\Classes\ComponentBase;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Rw\Impulsabalears\Models\RatingResult;
use Rw\Impulsabalears\Models\RatingForm;
use Rw\Impulsabalears\Models\RatingRatio;
use Rw\Impulsabalears\Models\RatingCalc;
use Rw\Impulsabalears\Models\RatingIsland;
use Rw\Impulsabalears\Models\RatingMeasure;
use Rw\Impulsabalears\Models\RatingCategory;


/**
 * RatingResultInfo Component
 */

class RatingResultInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'RatingResultInfo Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function getInfoRes($ncalc,$form_id)
    {
        $results = RatingResult::where('form_id',$form_id)->get();
        //dd($ncalc . "///" . $form_id);
        $category = RatingCategory::where("id",$results[0]['category_id'])->first();
        $island = RatingIsland::where("id",$results[0]['island_id'])->first();
        $measure = RatingMeasure::where("id",$results[0]['measure_id'])->first();
        $calc = RatingCalc::where('island_id',$results[0]["island_id"])->orwhere('measure_id',$results[0]["measure_id"])->orwhere('category_id',$results[0]["category_id"])->get();
        $calcBalears = RatingCalc::where('island_id',1)->get();
        //dd($calc);
        $ratiosc1 = RatingRatio::where("num_calc",$ncalc)->get();
        //$ratiosc2 = RatingRatio::where("num_calc","2")->get();
        //$ratiosc3 = RatingRatio::where("num_calc","3")->get();

        $area_balears = (60*60) * pi();
        $calc_res = array();
        $calc_temporal = array();
        foreach ($ratiosc1 as $ratio){
            $res_ratio              = $results->where('ratio_id',$ratio["id"])->first();
            $temp["ratio_id"]       = $ratio["id"];
            $temp["name"]           = $ratio["name"];
            $temp["definition"]     = $ratio["definition"];
            $temp["format"]         = $ratio["format"];
            $temp["user_val"]       = $res_ratio["year_1"];
            $temp["category_val"]   = $calc->where('category_id',$res_ratio["category_id"])->where('ratio_id',$ratio["id"])->pluck('year_1')->first();
            $temp["measure_val"]    = $calc->where('measure_id',$res_ratio["measure_id"])->where('ratio_id',$ratio["id"])->pluck('year_1')->first();
            $temp["island_val"]     = $calc->where('island_id',$res_ratio["island_id"])->where('ratio_id',$ratio["id"])->pluck('year_1')->first();
            $temp["balears"]        = $calcBalears->where('ratio_id',$ratio["id"])->pluck('year_1')->first();
            $user_width             = sqrt(abs(($temp["user_val"]/$temp["balears"]*$area_balears)/pi()))*2;
            $temp["user_width"]     = ($user_width>170 ? 170 : ($user_width<60 ? 60 : $user_width));
            $temp["category_width"] = round(sqrt(abs(($temp["category_val"]/$temp["balears"]*$area_balears)/pi()))*2,1);
            $temp["category_width"] = ($temp["category_width"]>170 ? 170 : ($temp["category_width"]<60 ? 60 : $temp["category_width"]));
            $temp["measure_width"]  = round(sqrt(abs(($temp["measure_val"]/$temp["balears"]*$area_balears)/pi()))*2,1);
            $temp["measure_width"]  = ($temp["measure_width"]>170 ? 170 : ($temp["measure_width"]<60 ? 60 : $temp["measure_width"]));
            $temp["island_width"]   = round(sqrt(abs(($temp["island_val"]/$temp["balears"]*$area_balears)/pi()))*2,1);
            $temp["island_width"]   = ($temp["island_width"]>170 ? 170 : ($temp["island_width"]<60 ? 60 : $temp["island_width"]));

            $calc_res[] = $temp;

            //dd($temp["category_width"]);
            /** dades per evolució temporal **/
            $temp_chart = array();
            $t_vals1 = array(); $t_vals2 = array(); $t_vals3 = array(); $t_vals4 = array(); $t_vals5 = array();
            array_push($t_vals1, $res_ratio["year_5"],$res_ratio["year_4"],$res_ratio["year_3"],$res_ratio["year_2"],$res_ratio["year_1"]);
            if (!is_null($calc->where('category_id',$res_ratio["category_id"])->where('ratio_id',$ratio["id"])->pluck('year_5')->first())
                && !is_null($calc->where('category_id',$res_ratio["category_id"])->where('ratio_id',$ratio["id"])->pluck('year_4')->first())
                && !is_null($calc->where('category_id',$res_ratio["category_id"])->where('ratio_id',$ratio["id"])->pluck('year_3')->first())
                && !is_null($calc->where('category_id',$res_ratio["category_id"])->where('ratio_id',$ratio["id"])->pluck('year_2')->first())){
                    array_push($t_vals2, $calc->where('category_id',$res_ratio["category_id"])->where('ratio_id',$ratio["id"])->pluck('year_5')->first(),
                        $calc->where('category_id',$res_ratio["category_id"])->where('ratio_id',$ratio["id"])->pluck('year_4')->first(),
                        $calc->where('category_id',$res_ratio["category_id"])->where('ratio_id',$ratio["id"])->pluck('year_3')->first(),
                        $calc->where('category_id',$res_ratio["category_id"])->where('ratio_id',$ratio["id"])->pluck('year_2')->first(),
                        $calc->where('category_id',$res_ratio["category_id"])->where('ratio_id',$ratio["id"])->pluck('year_1')->first());
            }

            if (!is_null($calc->where('measure_id',$res_ratio["measure_id"])->where('ratio_id',$ratio["id"])->pluck('year_5')->first())
                && !is_null($calc->where('measure_id',$res_ratio["measure_id"])->where('ratio_id',$ratio["id"])->pluck('year_4')->first())
                && !is_null($calc->where('measure_id',$res_ratio["measure_id"])->where('ratio_id',$ratio["id"])->pluck('year_3')->first())
                && !is_null($calc->where('measure_id',$res_ratio["measure_id"])->where('ratio_id',$ratio["id"])->pluck('year_2')->first())){
                    array_push($t_vals3, $calc->where('measure_id',$res_ratio["measure_id"])->where('ratio_id',$ratio["id"])->pluck('year_5')->first(),
                                 $calc->where('measure_id',$res_ratio["measure_id"])->where('ratio_id',$ratio["id"])->pluck('year_4')->first(),
                                 $calc->where('measure_id',$res_ratio["measure_id"])->where('ratio_id',$ratio["id"])->pluck('year_3')->first(),
                                 $calc->where('measure_id',$res_ratio["measure_id"])->where('ratio_id',$ratio["id"])->pluck('year_2')->first(),
                                 $calc->where('measure_id',$res_ratio["measure_id"])->where('ratio_id',$ratio["id"])->pluck('year_1')->first());
            }

            if (!is_null($calc->where('island_id',$res_ratio["island_id"])->where('ratio_id',$ratio["id"])->pluck('year_5')->first())
                && !is_null($calc->where('island_id',$res_ratio["island_id"])->where('ratio_id',$ratio["id"])->pluck('year_4')->first())
                && !is_null($calc->where('island_id',$res_ratio["island_id"])->where('ratio_id',$ratio["id"])->pluck('year_3')->first())
                && !is_null($calc->where('island_id',$res_ratio["island_id"])->where('ratio_id',$ratio["id"])->pluck('year_2')->first())){
                    array_push($t_vals4, $calc->where('island_id',$res_ratio["island_id"])->where('ratio_id',$ratio["id"])->pluck('year_5')->first(),
                                 $calc->where('island_id',$res_ratio["island_id"])->where('ratio_id',$ratio["id"])->pluck('year_4')->first(),
                                 $calc->where('island_id',$res_ratio["island_id"])->where('ratio_id',$ratio["id"])->pluck('year_3')->first(),
                                 $calc->where('island_id',$res_ratio["island_id"])->where('ratio_id',$ratio["id"])->pluck('year_2')->first(),
                                 $calc->where('island_id',$res_ratio["island_id"])->where('ratio_id',$ratio["id"])->pluck('year_1')->first());
            }

            if (!is_null($calcBalears->where('ratio_id',$ratio["id"])->pluck('year_5')->first())
                && !is_null($calcBalears->where('ratio_id',$ratio["id"])->pluck('year_4')->first())
                && !is_null($calcBalears->where('ratio_id',$ratio["id"])->pluck('year_3')->first())
                && !is_null($calcBalears->where('ratio_id',$ratio["id"])->pluck('year_2')->first())){
                    array_push($t_vals5, $calcBalears->where('ratio_id',$ratio["id"])->pluck('year_5')->first(),
                                 $calcBalears->where('ratio_id',$ratio["id"])->pluck('year_4')->first(),
                                 $calcBalears->where('ratio_id',$ratio["id"])->pluck('year_3')->first(),
                                 $calcBalears->where('ratio_id',$ratio["id"])->pluck('year_2')->first(),
                                 $calcBalears->where('ratio_id',$ratio["id"])->pluck('year_1')->first());
            }



            $temp_lvl2["ratio_id"] = $ratio["id"];
            $temp_lvl2["ratio_name"] = $ratio["name"];
            $temp_lvl2["ratio_def"] = $ratio["definition"];
            $temp_lvl2["user"] = $t_vals1;
            $temp_lvl2["format"] = $ratio["format"];
            $temp_lvl2["category_name"] = $category["name"];
            $temp_lvl2["measure_name"] = $measure["name"];
            $temp_lvl2["island_name"] = $island["name"];
            $temp_lvl2["category"] = $t_vals2;
            $temp_lvl2["measure"] = $t_vals3;
            $temp_lvl2["island"] = $t_vals4;
            $temp_lvl2["balears"] = $t_vals5;
            $temp_lvl2["evo_temporal"] = (($res_ratio["year_5"]!=NULL || $res_ratio["year_4"]!=NULL || $res_ratio["year_3"]!=NULL || $res_ratio["year_2"]!=NULL) ? true : false);
            $calc_temporal[] = $temp_lvl2;
        }

        $array_temporals = array();
        foreach ($calc_temporal as $t)
        {
            $array_temporals[] = $t["evo_temporal"];
        }

        $this->page['ratingCategory'] = $category;
        $this->page['ratingIsland'] = $island;
        $this->page['ratingMeasure'] = $measure;
        $this->page['ratingTemporal'] = !in_array(false, $array_temporals);

        $this->page['ratingRatiosc' . $ncalc] = $calc_res;
        $this->page['ratingTempc' . $ncalc] = $calc_temporal;
    }

    public function getInfoPos($ncalc, $form_id, $tpos)
    {
        $results = RatingResult::where('form_id',$form_id)->get();
        //dd($ncalc . "///" . $form_id);
        $category = RatingCategory::where("id",$results[0]['category_id'])->first();
        $island = RatingIsland::where("id",$results[0]['island_id'])->first();
        $measure = RatingMeasure::where("id",$results[0]['measure_id'])->first();

        $calc = RatingCalc::where('island_id',$results[0]["island_id"])->orwhere('measure_id',$results[0]["measure_id"])->orwhere('category_id',$results[0]["category_id"])->get();
        $calcBalears = RatingCalc::where('island_id',1)->get();
        //dd($calc);
        $ratios = RatingRatio::where("num_calc",$ncalc)->get();
        $tipusres = "category_id";
        if ($tpos == 2) $tipusres = "measure_id";
        else if ($tpos == 3) $tipusres ="island_id";

        $area_balears = (60*60) * pi();

        $dadesFIB = array();
        $calc_res = array();
        $calc_temporal = array();
        foreach ($ratios as $ratio){
            $res_ratio              = $results->where('ratio_id',$ratio["id"])->first();
            $dadesFIB = RatingCalc::where([["ratio_id",$ratio["id"]],[$tipusres,$res_ratio[$tipusres]]])->first();
            //dd($dadesFIB);
            $temp["ratio_id"]       = $ratio["id"];
            $temp["user_val"]       = $res_ratio["year_1"];
            $temp["name"]           = $ratio["name"];
            $temp["definition"]     = $ratio["definition"];
            $temp["format"]         = $ratio["format"];
            $temp["circle_margin"]  ="0px";
            $balears                = $calcBalears->where('ratio_id',$ratio["id"])->pluck('year_1')->first();
            $user_width             = sqrt(abs(($temp["user_val"]/$balears*$area_balears)/pi()))*2;
            $temp["user_width"]     = round($user_width>170 ? 170 : ($user_width<60 ? 60 : $user_width),1);

            $temp["missatge"] = 1;
            if ($temp["user_val"] < $dadesFIB["rati_q11"]) {
                $temp["circle_margin"] = "0px";
                $temp["missatge"] = 0;
                $temp["valor_tooltip"] = 5;
            }else if ($temp["user_val"] >= $dadesFIB["rati_q11"] && $temp["user_val"] < $dadesFIB["rati_q12"] && $temp["user_width"]>50) {
                $temp["circle_margin"] = "clamp(0px,calc(20% - " . round($temp["user_width"]/2,1) . "px),100%)";
                $temp["valor_tooltip"] = 5;
            }else if ($temp["user_val"] >= $dadesFIB["rati_q12"] && $temp["user_val"] < $dadesFIB["rati_q13"]) {
                $temp["circle_margin"] = "calc(40% - " . round($temp["user_width"]/2,1) . "px)";
                $temp["valor_tooltip"] = 10;
            }else if ($temp["user_val"] >= $dadesFIB["rati_q13"] && $temp["user_val"] < $dadesFIB["rati_q14"]) {
                $temp["circle_margin"] = "calc(60% - " . round($temp["user_width"]/2,1) . "px)";
                $temp["valor_tooltip"] = 15;
            }else if ($temp["user_val"] >= $dadesFIB["rati_q14"] && $temp["user_val"] < $dadesFIB["rati_q2"]) {
                $temp["circle_margin"] = "calc(80% - " . round($temp["user_width"]/2,1) . "px)";
                $temp["valor_tooltip"] = 20;
            }else if ($temp["user_val"] >= $dadesFIB["rati_q2"] && $temp["user_val"] < $dadesFIB["rati_q21"]) {
                $temp["circle_margin"] = "calc(100% - " . round($temp["user_width"]/2,1) . "px)";
                $temp["valor_tooltip"] = 25;
            }else if ($temp["user_val"] >= $dadesFIB["rati_q21"] && $temp["user_val"] < $dadesFIB["rati_q22"]) {
                $temp["circle_margin"] = "calc(125% - " . round($temp["user_width"]/2,1) . "px)";
                $temp["valor_tooltip"] = 30;
            }else if ($temp["user_val"] >= $dadesFIB["rati_q22"] && $temp["user_val"] < $dadesFIB["rati_q23"]) {
                $temp["circle_margin"] = "calc(145% - " . round($temp["user_width"]/2,1) . "px)";
                $temp["valor_tooltip"] = 35;
            }else if ($temp["user_val"] >= $dadesFIB["rati_q23"] && $temp["user_val"] < $dadesFIB["rati_q24"]) {
                $temp["circle_margin"] = "calc(165% - " . round($temp["user_width"]/2,1) . "px)";
                $temp["valor_tooltip"] = 40;
            }else if ($temp["user_val"] >= $dadesFIB["rati_q23"] && $temp["user_val"] < $dadesFIB["rati_q3"]) {
                $temp["circle_margin"] = "calc(195% - " . round($temp["user_width"]/2,1) . "px)";
                $temp["valor_tooltip"] = 45;
            }else if ($temp["user_val"] >= $dadesFIB["rati_q3"] && $temp["user_val"] < $dadesFIB["rati_q31"]) {
                $temp["circle_margin"] = "calc(210% - " . round($temp["user_width"]/2,1) . "px)";
                $temp["valor_tooltip"] = 50;
            }else if ($temp["user_val"] >= $dadesFIB["rati_q31"] && $temp["user_val"] < $dadesFIB["rati_q32"]) {
                $temp["circle_margin"] = "calc(225% - " . round($temp["user_width"]/2,1) . "px)";
                $temp["valor_tooltip"] = 55;
            }else if ($temp["user_val"] >= $dadesFIB["rati_q32"] && $temp["user_val"] < $dadesFIB["rati_q33"]) {
                $temp["circle_margin"] = "calc(245% - " . round($temp["user_width"]/2,1) . "px)";
                $temp["valor_tooltip"] = 60;
            }else if ($temp["user_val"] >= $dadesFIB["rati_q33"] && $temp["user_val"] < $dadesFIB["rati_q34"]) {
                $temp["circle_margin"] = "calc(265% - " . round($temp["user_width"]/2,1) . "px)";
                $temp["valor_tooltip"] = 65;
            }else if ($temp["user_val"] >= $dadesFIB["rati_q33"] && $temp["user_val"] < $dadesFIB["rati_q4"]) {
                $temp["circle_margin"] = "calc(295% - " . round($temp["user_width"]/2,1) . "px)";
                $temp["valor_tooltip"] = 70;
            }else if ($temp["user_val"] >= $dadesFIB["rati_q4"] && $temp["user_val"] < $dadesFIB["rati_q41"]) {
                $temp["circle_margin"] = "calc(320% - " . round($temp["user_width"]/2,1) . "px)";
                $temp["valor_tooltip"] = 75;
            }else if ($temp["user_val"] >= $dadesFIB["rati_q41"] && $temp["user_val"] < $dadesFIB["rati_q42"]) {
                $temp["circle_margin"] = "calc(345% - " . round($temp["user_width"]/2,1) . "px)";
                $temp["valor_tooltip"] = 80;
            }else if ($temp["user_val"] >= $dadesFIB["rati_q42"] && $temp["user_val"] < $dadesFIB["rati_q43"]) {
                $temp["circle_margin"] = "calc(365% - " . round($temp["user_width"]/2,1) . "px)";
                $temp["valor_tooltip"] = 85;
            }else if ($temp["user_val"] >= $dadesFIB["rati_q43"] && $temp["user_val"] < $dadesFIB["rati_q44"]) {
                $temp["circle_margin"] = "calc(385% - " . round($temp["user_width"]/2,1) . "px)";
                $temp["valor_tooltip"] = 90;
            }else if ($temp["user_val"] >= $dadesFIB["rati_q44"] && $temp["user_val"] < $dadesFIB["rati_q44"]) {
                $temp["circle_margin"] = "calc((100% * 4) - " . round(170-($temp["user_width"]/2),1) . "px - 10px)";
                $temp["valor_tooltip"] = 95;
            }else{
                $temp["circle_margin"] = "calc((100% * 4) - " . round(170-($temp["user_width"]/2),1) . "px - 10px)";
                $temp["valor_tooltip"] = 100;

            }
            $calc_res[] = $temp;
        }
        $this->page['ratingRatiospc' . $ncalc] = $calc_res;
        $this->page[" calcPos"] = $ncalc;
    }

    public function onRun()
    {


        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();

        $this->page['activeLocale'] = $activeLocale;

        $form_id = Session::get("rating_formid");
       //dd($form_id);
        if (is_null($form_id)) {
            // Obtener la URL de la página estática "about"
            $pageUrl = URL::to('/area-privada/aplicaciones/rating');

            // Redirigir al usuario a la página "about"
            return Redirect::to($pageUrl);
        }
        //dd("holiii0");
        //dd($form_id);
        $this->getInfoRes(1,$form_id);
        $this->getInfoRes(2,$form_id);
        $this->getInfoRes(3,$form_id);
        $this->page["form_id"] = $form_id;

        //duplicam les variables per generar els gràfics al pdf

        $this->page['PDFResc1'] = $this->page['ratingRatiosc1'];
        $this->page['PDFResc2'] = $this->page['ratingRatiosc2'];
        $this->page['PDFResc3'] = $this->page['ratingRatiosc3'];
        $this->page['PDFTempc1'] = $this->page['ratingTempc1'];
        $this->page['PDFTempc2'] = $this->page['ratingTempc2'];
        $this->page['PDFTempc3'] = $this->page['ratingTempc3'];
        $this->getInfoPos(1,$form_id,1);
        $this->page['PDFPos1c1'] = $this->page['ratingRatiospc1'];
        $this->getInfoPos(1,$form_id,2);
        $this->page['PDFPos2c1'] = $this->page['ratingRatiospc1'];
        $this->getInfoPos(1,$form_id,3);
        $this->page['PDFPos3c1'] = $this->page['ratingRatiospc1'];
        $this->getInfoPos(2,$form_id,1);
        $this->page['PDFPos1c2'] = $this->page['ratingRatiospc2'];
        $this->getInfoPos(2,$form_id,2);
        $this->page['PDFPos2c2'] = $this->page['ratingRatiospc2'];
        $this->getInfoPos(2,$form_id,3);
        $this->page['PDFPos3c2'] = $this->page['ratingRatiospc2'];
        $this->getInfoPos(3,$form_id,1);
        $this->page['PDFPos1c3'] = $this->page['ratingRatiospc3'];
        $this->getInfoPos(3,$form_id,2);
        $this->page['PDFPos2c3'] = $this->page['ratingRatiospc3'];
        $this->getInfoPos(3,$form_id,3);
        $this->page['PDFPos3c3'] = $this->page['ratingRatiospc3'];

    }

    public function onChangeFilters()
    {
        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();

        $this->page['activeLocale'] = $activeLocale;

        $calculadora = post("calculadora");

        $tipusRes = ($calculadora==2 ? post("rating_filtersc2") : ($calculadora==3 ? post("rating_filtersc3") : post("rating_filtersc1")));
        $form_id = Session::get("rating_formid");

        switch ($tipusRes){
            case 'c'.$calculadora.'res':
                $this->getInfoRes($calculadora,$form_id);
                break;
            case 'c'.$calculadora.'pos1':
                $this->getInfoPos($calculadora,$form_id,1);
                $this->page['position'] = 1;
                break;
            case 'c'.$calculadora.'pos2':
                $this->getInfoPos($calculadora,$form_id,2);
                $this->page['position'] = 2;
                break;
            case 'c'.$calculadora.'pos3':
                $this->getInfoPos($calculadora,$form_id,3);
                $this->page['position'] = 3;
                break;
        }

    }

    //Duplicar formulari
    public function onReturnForm()
    {
        $form_id = post('form_id');
        //dd($form_id);

        $form = RatingForm::where('id',$form_id)->first();
        $clone = $form->replicate();
        $clone["is_result"]=0;
        //dd($clone);
        $clone->push();
        return true;
    }
}
