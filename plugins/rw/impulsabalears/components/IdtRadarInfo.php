<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\IdtResult;
use Rw\Impulsabalears\Models\IdtRegion;
use Rw\Impulsabalears\Models\IdtDetail;
use Rw\Impulsabalears\Models\IdtSet;



/**
 * IdtRadarInfo Component
 */
class IdtRadarInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'IdtRadarInfo Component',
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

        $this->page['regions'] = IdtRegion::select('rw_impulsabalears_idt_regions.*', 'rw_impulsabalears_idt_countries.country_desc')
            ->join('rw_impulsabalears_idt_countries', 'rw_impulsabalears_idt_regions.country_code', '=', 'rw_impulsabalears_idt_countries.country_code')
            ->orderBy('rw_impulsabalears_idt_countries.order', 'desc')
            ->orderBy('rw_impulsabalears_idt_countries.country_desc', 'asc')
            ->orderBy('rw_impulsabalears_idt_regions.region', 'asc')
            ->get();

            // Aplicar la traducció manualment
            /*$sets = IdtSet::select('set_code_sel', 'set_desc', 'set_group')->distinct()->get();

            foreach ($sets as $set) {
                dd($set->getAttributeTranslated('set_desc'));
            }*/
            $sets = IdtSet::all(); // Carrega tots els models completament

            // Aplica el filtratge únic
            $uniqueSets = $sets->unique(function ($item) {
                return $item->set_code_sel . $item->set_desc . $item->set_group;
            });

            // Reorganitza els índexs
            $uniqueSets = $uniqueSets->values();

            
            //dd($uniqueSets);
            //dd($activeLocale);
            $this->page['sets'] = $uniqueSets;

        //dd($this->page['sets']);
        $this->loadChartData("ES53"); // Región inicial por defecto
    }

    public function onUpdateChart()
    {
        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();
        $this->page['activeLocale'] = $activeLocale;

        $region = post('region');
        $benchmarks = post('benchmarks', []); // Benchmarks seleccionados

        if (!$region || $region === "") {
            $region = 'ES53';
        }
    
        // Etiquetas del radar (si son necesarias en el frontend)
        $spiderLabels = [
            "es" => ["Pilar 1", "Pilar 2", "Pilar 3", "Pilar 4", "Pilar 5", "Pilar 6", "Pilar 7", "Pilar 8", "Pilar 9", "Pilar 10", "Pilar 11", "Pilar 12", "Pilar 13", "Pilar 14", "Pilar 15"],
            "ca" => ["Pilar 1", "Pilar 2", "Pilar 3", "Pilar 4", "Pilar 5", "Pilar 6", "Pilar 7", "Pilar 8", "Pilar 9", "Pilar 10", "Pilar 11", "Pilar 12", "Pilar 13", "Pilar 14", "Pilar 15"]
        ];
    
        // Datos de la serie base
        $spiderBase = IdtDetail::where('nuts', $region)->where('level', '>', 0)->orderBy('order_radar')->pluck('current_score')->toArray();
       // $baseName = IdtRegion::where('nuts', $region)->value('region');
        $baseInfo = IdtDetail::where('nuts', $region)->where('level',0)->first();
        $baseDetails = IdtDetail::where('nuts', $region)->where('level',0)->first();
        $this->page['baseDetails'] = $baseDetails;

        $baseRegion = IdtRegion::where('nuts', $region)->first();
        $baseName = $baseRegion ? $baseRegion->getAttributeTranslated('region') : '';

        // Datos de benchmarks
        $camp1 = isset($benchmarks[0]) ? (substr($benchmarks[0],0,2)=="ST" ? "set_code" : "nuts") : null;
        $value1 = isset($benchmarks[0]) ? $benchmarks[0] : null;
        if ($value1 =="ST02") $value1 = $value1 . "_" . $baseInfo['set_section'];
        $spiderSerie1 = isset($benchmarks[0]) ? IdtDetail::where($camp1, $value1)->where('level', '>', 0)->orderBy('order_radar')->pluck('current_score')->toArray() : [];
        if (count($benchmarks)>0 && substr($benchmarks[0],0,2)=="ST")
        {
           // $serieName1 = isset($benchmarks[0]) ? IdtSet::where('set_code', $value1)->value('set_desc') : null;
            $serieSet1 = IdtSet::where('set_code', $value1)->first();
            $serieName1 = $serieSet1 ? $serieSet1->getAttributeTranslated('set_desc_detail') : null;
            $serieDetails1 = IdtDetail::where('set_code', $value1)->where('level',0)->first();
        }else{
            //$serieName1 = isset($benchmarks[0]) ? IdtRegion::where('nuts', $value1)->value('region') : null;
            $serieRegion1 = IdtRegion::where('nuts', $value1)->first();
            $serieName1 = $serieRegion1 ? $serieRegion1->getAttributeTranslated('region') : null;
            $serieDetails1 = IdtDetail::where('nuts', $value1)->where('level',0)->first();
        }
        //$this->page['serieDetails1'] = $serieDetails1;
        
    
        $camp2 = isset($benchmarks[1]) ? (substr($benchmarks[1],0,2)=="ST" ? "set_code" : "nuts") : null;
        $value2 = isset($benchmarks[1]) ? $benchmarks[1] : null;
        if ($value2 =="ST02") $value2 = $value2 . "_" . $baseInfo['set_section'];
        $spiderSerie2 = isset($benchmarks[1]) ? IdtDetail::where($camp2, $value2)->where('level', '>', 0)->orderBy('order_radar')->pluck('current_score')->toArray() : [];
        if (count($benchmarks)>1 && substr($benchmarks[1],0,2)=="ST")
        {
           // $serieName2 = isset($benchmarks[1]) ? IdtSet::where('set_code', $value2)->value('set_desc') : null;
             $serieSet2 = IdtSet::where('set_code', $value2)->first();
            $serieName2 = $serieSet2 ? $serieSet2->getAttributeTranslated('set_desc_detail') : null;
            $serieDetails2 = IdtDetail::where('set_code', $value2)->where('level',0)->first();
        }else{
            //$serieName2 = isset($benchmarks[1]) ? IdtRegion::where('nuts', $value2)->value('region') : null;
            $serieRegion2 = IdtRegion::where('nuts', $value2)->first();
            $serieName2 = $serieRegion2 ? $serieRegion2->getAttributeTranslated('region') : null;
            $serieDetails2 = IdtDetail::where('nuts', $value2)->where('level',0)->first();
        }
       // $this->page['serieDetails2'] = $serieDetails2;

        $resultsidt = IdtResult::where('level',0)->get();
    
       //dd($serieName2);
        // Devolver los datos como JSON
        $partialHtml = $this->renderPartial('Aplicacions/IDT/comparadorDetail', [
            'spiderLabels' => $spiderLabels,
            'spiderBase' => $spiderBase,
            'spiderSerie1' => $spiderSerie1,
            'spiderSerie2' => $spiderSerie2,
            'baseName' => $baseName,
            'serieName1' => $serieName1,
            'serieName2' => $serieName2,
            'serieDetails1' => $serieDetails1,
            'serieDetails2' => $serieDetails2,
            'idt'=> $resultsidt,
            'countData' => count($benchmarks),
            'activeLocale' => $activeLocale
        ]);
    
        // Devolver los datos como JSON junto con el HTML del partial
        return [
            'partialHtml' => $partialHtml,
            'spiderLabels' => $spiderLabels,
            'spiderBase' => $spiderBase,
            'spiderSerie1' => $spiderSerie1,
            'spiderSerie2' => $spiderSerie2,
            'baseName' => $baseName,
            'serieName1' => $serieName1,
            'serieName2' => $serieName2,
            'activeLocale' => $activeLocale
        ];
        
    }

    private function loadChartData($region = null)
    {

        $region = $region ?: post('region', 'ES53');
        $benchmarks = post('benchmarks', []);

        $spiderLabels = [
            "es" => ["Pilar 1", "Pilar 2", "Pilar 3", "Pilar 4", "Pilar 5", "Pilar 6", "Pilar 7", "Pilar 8", "Pilar 9", "Pilar 10", "Pilar 11", "Pilar 12", "Pilar 13", "Pilar 14", "Pilar 15"],
            "ca" => ["Pilar 1", "Pilar 2", "Pilar 3", "Pilar 4", "Pilar 5", "Pilar 6", "Pilar 7", "Pilar 8", "Pilar 9", "Pilar 10", "Pilar 11", "Pilar 12", "Pilar 13", "Pilar 14", "Pilar 15"]
        ];

        $this->page['spiderLabels'] = $spiderLabels;

        $base = IdtDetail::where('nuts', $region)->where('level', '>', 0)->orderBy('order_radar')->pluck('current_score')->toArray();
        
        $baseDetails = IdtDetail::where('nuts', $region)->where('level',0)->first();

        $this->page['spiderBase'] = $base;
        $this->page['baseDetails'] = $baseDetails;
    }
}
