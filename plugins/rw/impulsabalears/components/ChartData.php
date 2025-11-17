<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\RatingResult;
use Rw\Impulsabalears\Models\RatingCalc;
use Rw\Impulsabalears\Models\RatingRatio;
use Rw\Impulsabalears\Models\RatingCategory;
use Rw\Impulsabalears\Models\RatingIsland;
use Rw\Impulsabalears\Models\RatingMeasure;

/**
 * ChartData Component
 */
class ChartData extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'ChartData Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [
            'form_id' => [
                'title'       => 'Form ID',
                'description' => 'The ID of the form',
                'type'        => 'string',
            ],
            'calc_id' => [
                'title'       => 'Calculation ID',
                'description' => 'The ID of the calculation',
                'type'        => 'string',
            ],
            'ratio_id' => [
                'title'       => 'Ratio ID',
                'description' => 'The ID of the calculation',
                'type'        => 'string',
            ],
        ];
    }

    public function onRun()
    {
        $this->page['chartData'] = $this->loadChartData();
    }

    protected function loadChartData()
    {
        $form_id = (int) $this->property('form_id'); // Convertir a entero
        $ncalc = (int) $this->property('calc_id'); // Convertir a entero
        $nratio = (int) $this->property('ratio_id'); // Convertir a entero

        $results = RatingResult::where('form_id',$form_id)->where('ratio_id',$nratio)->first();
        $category = RatingCategory::where("id",$results['category_id'])->first();
        $island = RatingIsland::where("id",$results['island_id'])->first();
        $measure = RatingMeasure::where("id",$results['measure_id'])->first();
        $calc = RatingCalc::where('island_id',$results["island_id"])->orwhere('measure_id',$results["measure_id"])->orwhere('category_id',$results["category_id"])->get();
        $calcBalears = RatingCalc::where('island_id',1)->get();
        $ratio = RatingRatio::where("id",$nratio)->first();

       // foreach ($ratios as $ratio)
        //{
            $temp_chart = array();
            $t_vals1 = array(); $t_vals2 = array(); $t_vals3 = array(); $t_vals4 = array(); $t_vals5 = array(); 
            array_push($t_vals1, $results["year_5"],$results["year_4"],$results["year_3"],$results["year_2"],$results["year_1"]);
            array_push($t_vals2, $calc->where('category_id',$results["category_id"])->where('ratio_id',$ratio["id"])->pluck('year_5')->first(),
                                 $calc->where('category_id',$results["category_id"])->where('ratio_id',$ratio["id"])->pluck('year_4')->first(),
                                 $calc->where('category_id',$results["category_id"])->where('ratio_id',$ratio["id"])->pluck('year_3')->first(),
                                 $calc->where('category_id',$results["category_id"])->where('ratio_id',$ratio["id"])->pluck('year_2')->first(),
                                 $calc->where('category_id',$results["category_id"])->where('ratio_id',$ratio["id"])->pluck('year_1')->first());
            array_push($t_vals3, $calc->where('measure_id',$results["measure_id"])->where('ratio_id',$ratio["id"])->pluck('year_5')->first(),
                                 $calc->where('measure_id',$results["measure_id"])->where('ratio_id',$ratio["id"])->pluck('year_4')->first(),
                                 $calc->where('measure_id',$results["measure_id"])->where('ratio_id',$ratio["id"])->pluck('year_3')->first(),
                                 $calc->where('measure_id',$results["measure_id"])->where('ratio_id',$ratio["id"])->pluck('year_2')->first(),
                                 $calc->where('measure_id',$results["measure_id"])->where('ratio_id',$ratio["id"])->pluck('year_1')->first());
            array_push($t_vals4, $calc->where('island_id',$results["island_id"])->where('ratio_id',$ratio["id"])->pluck('year_5')->first(),
                                 $calc->where('island_id',$results["island_id"])->where('ratio_id',$ratio["id"])->pluck('year_4')->first(),
                                 $calc->where('island_id',$results["island_id"])->where('ratio_id',$ratio["id"])->pluck('year_3')->first(),
                                 $calc->where('island_id',$results["island_id"])->where('ratio_id',$ratio["id"])->pluck('year_2')->first(),
                                 $calc->where('island_id',$results["island_id"])->where('ratio_id',$ratio["id"])->pluck('year_1')->first());
            array_push($t_vals5, $calcBalears->where('ratio_id',$ratio["id"])->pluck('year_5')->first(),
                                 $calcBalears->where('ratio_id',$ratio["id"])->pluck('year_4')->first(),
                                 $calcBalears->where('ratio_id',$ratio["id"])->pluck('year_3')->first(),
                                 $calcBalears->where('ratio_id',$ratio["id"])->pluck('year_2')->first(),
                                 $calcBalears->where('ratio_id',$ratio["id"])->pluck('year_1')->first());
            $temp_lvl2["ratio_id"] = $ratio["id"];
            $temp_lvl2["ratio_name"] = $ratio["name"];
            $temp_lvl2["ratio_def"] = $ratio["definition"];
            $temp_lvl2["user"] = $t_vals1;
            $temp_lvl2["category_name"] = $category["name"];
            $temp_lvl2["measure_name"] = $measure["name"];
            $temp_lvl2["island_name"] = $island["name"];
            $temp_lvl2["category"] = $t_vals2;
            $temp_lvl2["measure"] = $t_vals3;
            $temp_lvl2["island"] = $t_vals4;
            $temp_lvl2["balears"] = $t_vals5;
            $temp_lvl2["evo_temporal"] = (($results["year_5"]!=NULL || $results["year_4"]!=NULL || $results["year_3"]!=NULL || $results["year_2"]!=NULL) ? true : false);
            $calc_temporal = $temp_lvl2;
       // }
        //$this->page['chartRatingTemporal'] = !in_array(false, $array_temporals);
        //dd($calc_temporal);
        //$this->page['chartRatingTemp'] = $calc_temporal;      
        return $calc_temporal;
    }
}
