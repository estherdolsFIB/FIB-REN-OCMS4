<?php namespace Rw\Impulsabalears\Controllers;
use RainLab\Translate\Classes\Translator;

use Backend\Classes\Controller;
use Cms\Classes\Controller as CmsController;
use Dompdf\Dompdf;
use Renatio\DynamicPDF\Classes\PDF;
use Rw\Impulsabalears\Models\Cnae;
use Rw\Impulsabalears\Models\RatingIsland;
use Rw\Impulsabalears\Models\RatingUnit;
use Rw\Impulsabalears\Models\RatingForm;
use Rw\Impulsabalears\Models\RatingResult;
use Rw\Impulsabalears\Models\RatingMeasure;
use Rw\Impulsabalears\Models\RatingCategory;
use Rw\Impulsabalears\Models\RatingRatio;
use Rw\Impulsabalears\Models\RatingCalc;
use Rw\Impulsabalears\Models\EsgTopic;
use Rw\Impulsabalears\Models\EsgSubtopic;
use Rw\Impulsabalears\Models\EsgIndicator;
use Rw\Impulsabalears\Models\EsgPdf;
use URL;
use Response;
use GuzzleHttp\Client;

class PdfController extends Controller
{
    public function generatePdfRating($locale,$form_id, $calc)
    {
        // Ejemplo de obtención de datos, ajustar según sea necesario
        
        \App::setLocale($locale);
        ini_set('memory_limit', '256M');
        ini_set('max_execution_time', 300);
        //dd($activeLocale);

        $form = RatingForm::where('id', $form_id)->first();
        $cnae = Cnae::where('id', $form["cnae_id"])->first();
        $island = RatingIsland::where('id',$form["island_id"])->first();
        $unit = RatingUnit::where('id',$form["unit_id"])->first();
       // dd($unit);
        $resultats = RatingResult::where('form_id',$form_id)->get();
        $result = RatingResult::where('form_id',$form_id)->first();
        $category = RatingCategory::where('id',$result["category_id"])->first();
        $measure = RatingMeasure::where('id',$result["measure_id"])->first();

        $ratios = RatingRatio::where('num_calc',$calc)->get();
        $ratios_def = array();
        $temp_global = 0;
        /*foreach ($resultats as $r)
        {
            $r["teTemporal"] = (($r["year_5"]!=NULL || $r["year_4"]!=NULL || $r["year_3"]!=NULL || $r["year_2"]!=NULL) ? true : false);
            if ($r["teTemporal"]) {
                $temp_global++;
            }
            
        }*/
        $calcCat = new RatingCalc;
        $calcMida = new RatingCalc;
        $calcIlla = new RatingCalc;
        $calcBalears = new RatingCalc;
        foreach ($ratios as $r) {
            $result = RatingResult::where('form_id',$form_id)->where('ratio_id', $r->id)->first();
            $calcCat = RatingCalc::where('category_id', $result->category_id)->where('ratio_id', $r->id)->first();
            $calcMida = RatingCalc::where('measure_id',$result->measure_id)->where('ratio_id',$r->id)->first();
            $calcIlla = RatingCalc::where('island_id',$result->island_id)->where('ratio_id',$r->id)->first();
            $calcBalears = RatingCalc::where('island_id',1)->where('ratio_id',$r->id)->first();
            $num_decs= ($r["format"]==1 ? 2 : ($r["format"]==2 ? 1 : 0));
            $perc = ($r["format"]==2 ? '%' : '');
            $ratio = [
                'name' => $r->name,
                'definition' => $r->definition,
                'dades_usuari' => [
                    'year_1' => number_format($result->year_1,$num_decs,',','.') . $perc,
                    'year_2' => (is_null($result->year_2) ? '-' : number_format($result->year_2,$num_decs,',','.') . $perc),
                    'year_3' => (is_null($result->year_3) ? '-' : number_format($result->year_3,$num_decs,',','.') . $perc),
                    'year_4' => (is_null($result->year_4) ? '-' : number_format($result->year_4,$num_decs,',','.') . $perc),
                    'year_5' => (is_null($result->year_5) ? '-' : number_format($result->year_5,$num_decs,',','.') . $perc),
                ],
                'dades_sector' => [],
                'dades_mida' => [],
                'dades_illa' => [],
                'dades_balears' => []
            ];
            if ($calcCat) {
                $ratio['dades_sector'] = [
                    'year_1' => number_format($calcCat->year_1,$num_decs,',','.') . $perc,
                    'year_2' => number_format($calcCat->year_2,$num_decs,',','.') . $perc,
                    'year_3' => number_format($calcCat->year_3,$num_decs,',','.') . $perc,
                    'year_4' => number_format($calcCat->year_4,$num_decs,',','.') . $perc,
                    'year_5' => number_format($calcCat->year_5,$num_decs,',','.') . $perc,
                ];
            }
            if ($calcMida) {
                $ratio['dades_mida'] = [
                    'year_1' => number_format($calcMida->year_1,$num_decs,',','.') . $perc,
                    'year_2' => number_format($calcMida->year_2,$num_decs,',','.') . $perc,
                    'year_3' => number_format($calcMida->year_3,$num_decs,',','.') . $perc,
                    'year_4' => number_format($calcMida->year_4,$num_decs,',','.') . $perc,
                    'year_5' => number_format($calcMida->year_5,$num_decs,',','.') . $perc,
                ];
            }
            if ($calcIlla) {
                $ratio['dades_illa'] = [
                    'year_1' => number_format($calcIlla->year_1,$num_decs,',','.') . $perc,
                    'year_2' => number_format($calcIlla->year_2,$num_decs,',','.') . $perc,
                    'year_3' => number_format($calcIlla->year_3,$num_decs,',','.') . $perc,
                    'year_4' => number_format($calcIlla->year_4,$num_decs,',','.') . $perc,
                    'year_5' => number_format($calcIlla->year_5,$num_decs,',','.') . $perc
                ];
            }
            if ($calcBalears) {
                $ratio['dades_balears'] = [
                    'year_1' => number_format($calcBalears->year_1,$num_decs,',','.') . $perc,
                    'year_2' => number_format($calcBalears->year_2,$num_decs,',','.') . $perc,
                    'year_3' => number_format($calcBalears->year_3,$num_decs,',','.') . $perc,
                    'year_4' => number_format($calcBalears->year_4,$num_decs,',','.') . $perc,
                    'year_5' => number_format($calcBalears->year_5,$num_decs,',','.') . $perc
                ];
            }
            $ratios_def[] = $ratio;
            $calcCat = new RatingCalc;
            $calcMida = new RatingCalc;
            $calcIlla = new RatingCalc;
            $calcBalears = new RatingCalc;
            //dd($ratio);
        }
       // dd($ratios_def);
        // Datos para la plantilla
        $data = [
            'idioma' => $locale,
            'form_id' => $form_id,
            'form' => $form,
            'cnae' => $cnae["code"] . " - " . $cnae["name"],
            'island' => $island["name"],
            'unit' => $unit["name"],
            'category' => $category["name"],
            'measure' => $measure["name"],
            'ratios' => $ratios_def,
            'te_temporal' => 1,//($temp_global==count($resultats) ? 1 : 0),
            //'dades_temporal' => $dades_temporal,
            // Otros datos según sea necesario
        ];

        //dd($data);

        // Genera el PDF usando la plantilla y los datos recibidos
        $pdf = PDF::loadTemplate('rating-calc'.$calc, $data);
//dd($pdf);
        // Devuelve el PDF como una respuesta para descargar
        return Response::make($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="irating_result.pdf"',
        ]);
    }

    

    public function generatePdfESG($locale,$pdf_id)
    {
        

        $esgInfoE = EsgTopic::where('dimension','E')->get();
        $esgInfoS = EsgTopic::where('dimension','S')->get();
        $esgInfoG = EsgTopic::where('dimension','G')->get();

        /** dades guardades per l'usuari **/
        $esgPdf = EsgPdf::where('id',$pdf_id)->first();

        //$subtopicsUser = EsgTopic::subtopics()->whereIn('rw_impulsabalears_esg_subtopics.id',explode(',',$esgPdf["subtopics"]))->get();
        $subtopicIds = explode(',', $esgPdf["subtopics"]);
        $indIds = explode(',', $esgPdf["indicators"]);

        $indsSTUser = EsgSubtopic::whereHas('indicadors', function ($query) use ($indIds) {
                                    $query->whereIn('id', $indIds);
                                })->pluck('id')->toArray();
        //dd($indsSTUser);
        //$IndsUser = EsgIndicator::whereIn('id', $indIds)->get();
        $subtopicsUserDef = Array();
        $SubtopicsUserDef = collect($subtopicIds)->merge($indsSTUser)->unique()->values()->all();

        $numSTGob = 0;
        foreach ($SubtopicsUserDef as $i)
        {
            if ($i>=32) $numSTGob++;
        }
        //dd($SubtopicsUserDef[count($SubtopicsUserDef)-1]);
        //dd($subtopicsUserE[0]->subtopics()[0]->indicadors());
        $data=[
            'idioma' => $locale,
            'data_E' => $esgInfoE,
            'data_S' => $esgInfoS,
            'data_G' => $esgInfoG,
            'SubtopicsUser' => $SubtopicsUserDef,
            'IndsUser' => $indIds,
            'numSTGob' => $numSTGob,
            'darrerGob'=> $SubtopicsUserDef[count($SubtopicsUserDef)-1],
        ];
        //dd($numSTGob);
        $pdf = PDF::loadTemplate('esg-reporting', $data);

        // Devuelve el PDF como una respuesta para descargar
        return Response::make($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="iesg_resultados.pdf"',
        ]);
    }

}

