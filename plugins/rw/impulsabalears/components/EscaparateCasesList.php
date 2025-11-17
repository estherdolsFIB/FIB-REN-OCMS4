<?php namespace Rw\Impulsabalears\Components;

use Carbon\Carbon;
use Cms\Classes\ComponentBase;
use Illuminate\Support\Facades\DB;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\RenCase;
use Rw\Impulsabalears\Models\Apa;
use Rw\Impulsabalears\Models\Axis;

/**
 * EscaparateCasesList Component
 */
class EscaparateCasesList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'escaparateCasesList Component',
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

        $cases = RenCase::orderBy('created_at', 'desc');
        $apas = Apa::get();
        $axes = Axis::get();

        $this->page['cases'] = $cases;
        $this->page['apas'] = $apas;
        $this->page['axes'] = $axes;

        $this->page['activeLocale'] = $activeLocale;
        $isMobile = preg_match("/(iPod|iPhone|iPad|iPad.*Mobile|mobile|android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);

        $this->page['isMobile'] = $isMobile;

        //treim les 9 fitxes més recents
        $cases = RenCase::orderBy('id', 'desc')->paginate(9);

        //->where('published_at', '>', $nYears[0] - 1 . '-12-31') // filtres apas y axes
        $this->page['cases'] = $cases;
    }

    public function onChangeFilters() 
    {    
        $sublist1 = explode('///', post('checked'));

        $apas_list= array();
        if (!empty($sublist1[0]))
        {
            $apas_list = explode(',',$sublist1[0]);
        }

        $ejes_list= array();
        if (!empty($sublist1[1]))
        {
            $ejes_list = explode(',',$sublist1[1]);
        }



        $query = RenCase::whereNotNull('created_at');
        if (!empty($apas_list) && count($apas_list)>0)
        {
            $query = $query->whereHas('apas', function($q) use ($apas_list)
                    {
                        $q->whereIn('apa_id', $apas_list);
                    });
        }



        if (!empty($ejes_list) && count($ejes_list)>0)
        {
            $query = $query->WhereHas('axes', function($q) use ($ejes_list)
            {
                $q->WhereIn('axis_id', $ejes_list);
            });
        }

        /*$cases = RenCase::whereHas('apas', function($q) use ($apas_list)
                {
                    $q->whereIn('apa_id', $apas_list);
                })->orWhereHas('axes', function($q) use ($ejes_list)
                {
                    $q->WhereIn('axis_id', $ejes_list);
                })
                ->paginate(3);*/
   
        $cases = $query->orderBy('created_at', 'desc')->paginate(9);
       // dd($cases);
       // $cases = RenCase::whereIn('apas', $apas_list)->orderBy('created_at', 'desc')->paginate(3);
        $this->page['cases'] = $cases;
        //echo $query;

    }

    public function onPartialPagination() 
    {
        $apas_list = explode(',',post('apas'));

        $ejes_list = explode(',',post('ejes'));

    }

}
