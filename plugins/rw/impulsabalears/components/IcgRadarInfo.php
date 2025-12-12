<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\IcgRadarChart;
use Rw\Impulsabalears\Models\IcgRegion;
use Rw\Impulsabalears\Models\IcgSet;

use Illuminate\Support\Facades\Response;
use Input;

/**
 * IcgRadarInfo Component
 */
class IcgRadarInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'IcgRadarInfo Component',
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

        $ICGspiderBalears = IcgRadarChart::where('level','>',0)->where('nuts','ES53')->orderby('order_radar')->pluck('current_score')->toArray();
        //dd($ICGspiderBalears);
        $ICGspiderBalearsDetail = IcgRadarChart::where('level',0)->where('nuts','ES53')->get();

        $ICGRegionsSelector = IcgRegion::join('rw_impulsabalears_icg_countries', 'rw_impulsabalears_icg_countries.country_code','=','rw_impulsabalears_icg_regions.country_code')->where('nuts','<>','ES53')->select('rw_impulsabalears_icg_regions.*','rw_impulsabalears_icg_countries.country_desc')->orderby('rw_impulsabalears_icg_countries.country_desc')->orderby('rw_impulsabalears_icg_regions.region')->get();

        $ICGSetSelector = IcgSet::orderby('set_code')->get();
        //dd($ICGRegionsSelector[0]["icgcountry"]["country_desc"]);
        $ICGspiderLabels = array(
            "es" => array("Subíndice I · Requerimientos básicos","Pilar 1 · Instituciones", "Pilar 2 · Estabilidad macroeconómica", "Pilar 3 · Infraestructuras", "Pilar 4 · Salud", "Pilar 5 · Educación básica","Subíndice II · Impulsores de la eficiencia", "Pilar 6 · Educación superior", "Pilar 7 · Eficiencia del mercado de trabajo", "Pilar 8 · Tamaño del mercado", "Subíndice III · Impulsores de la innovación", "Pilar 9 · Preparación tecnológica", "Pilar 10 · Sofisticación empresarial", "Pilar 11 · Capacidad innovadora"),
            "ca" => array("Subíndex I · Requeriments bàsics", "Pilar 1 · Institucions", "Pilar 2 · Estabilitat macroeconòmica", "Pilar 3 · Infraestructures", "Pilar 4 · Salut", "Pilar 5 · Educació bàsica", "Subíndex II · Impulsors de l'eficiència", "Pilar 6 · Educació superior", "Pilar 7 · Eficiència del mercat de treball", "Pilar 8 · Mida del mercat", "Subíndex III · Impulsors de la innovació", "Pilar 9 · Preparació tecnològica", "Pilar 10 · Sofisticació empresarial", "Pilar 11 · Capacitat innovadora")
        );
        $ICGspiderLabels = array(
            "es" => array("Subíndice I","Pilar 1", "Pilar 2", "Pilar 3", "Pilar 4", "Pilar 5","Subíndice II", "Pilar 6", "Pilar 7", "Pilar 8", "Subíndice III", "Pilar 9", "Pilar 10", "Pilar 11"),
            "ca" => array("Subíndex I", "Pilar 1", "Pilar 2", "Pilar 3", "Pilar 4", "Pilar 5", "Subíndex II", "Pilar 6", "Pilar 7", "Pilar 8", "Subíndex III", "Pilar 9", "Pilar 10", "Pilar 11")
        );
       /*$array2 = $ICGspiderBalears;
        dd(array_values($array2));*/
        //dd(Response::json($ICGspiderLabels));
        $this->page['activeLocale'] = $activeLocale;
        $this->page["ICGSpiderLabels"] = $ICGspiderLabels;
        $this->page["ICGSpiderBalears"] = array_values($ICGspiderBalears);
        $this->page["ICGRegionsSelector"] = $ICGRegionsSelector;
        $this->page["ICGSetSelector"] = $ICGSetSelector;
        $this->page["ICGspiderBalearsDetail"] = $ICGspiderBalearsDetail;
    }

    public function onFilter() {

        $translator = Translator::instance();
        $activeLocale = $translator->getLocale();
        $nuts = Input::get('SelRegionsICG');
        
        // Inicializar variables vacías
        $this->page['ICGSpiderRegion'] = [];
        $this->page['ICGSpiderRegion2'] = [];
        $this->page["ICGspiderRegionDetail"] = null;
        $this->page["ICGspiderRegionDetail2"] = null;
        
        if ($nuts!=null && count($nuts)>0){
        // $rama = post('selector_rama');
            $ICGspiderRegion = IcgRadarChart::where('level','>',0)->where('nuts',$nuts[0])->orderby('order_radar')->pluck('current_score')->toArray();
            $ICGspiderRegionDetail = IcgRadarChart::where('level',0)->where('nuts',$nuts[0])->get();

            $this->page['ICGSpiderRegion'] = array_values($ICGspiderRegion);
            $this->page["ICGspiderRegionDetail"] = $ICGspiderRegionDetail;
            
            if (count($nuts)>1){
                $ICGspiderRegion2 = IcgRadarChart::where('level','>',0)->where('nuts',$nuts[1])->orderby('order_radar')->pluck('current_score')->toArray();
                $ICGspiderRegionDetail2 = IcgRadarChart::where('level',0)->where('nuts',$nuts[1])->get();
                $this->page['ICGSpiderRegion2'] = array_values($ICGspiderRegion2);
                $this->page["ICGspiderRegionDetail2"] = $ICGspiderRegionDetail2;
            }
            //dd($branch);
            $this->page['activeLocale'] = $activeLocale;
           // dd($ICGspiderRegionDetail);
        }
        $ICGspiderBalearsDetail = IcgRadarChart::where('level',0)->where('nuts','ES53')->get();
        $this->page["ICGspiderBalearsDetail"] = $ICGspiderBalearsDetail;
    }
}
