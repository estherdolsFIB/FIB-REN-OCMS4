<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use October\Rain\Support\Facades\Auth;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\EsgTopic;
use Rw\Impulsabalears\Models\EsgPdf;

/**
 * EsgInfo Component
 */
class EsgInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'EsgInfo Component',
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

        $esgInfoE = EsgTopic::where('dimension','E')->get();
        $esgInfoS = EsgTopic::where('dimension','S')->get();
        $esgInfoG = EsgTopic::where('dimension','G')->get();

        $esgcolors = ["u-bg-color-primary-light","u-bg-color-tertiary", "u-bg-color-text", "u-bg-color-soft-grey"];

        $this->page['activeLocale'] = $activeLocale;
        $this->page["esgInfoE"] = $esgInfoE;
        $this->page["esgInfoS"] = $esgInfoS;
        $this->page["esgInfoG"] = $esgInfoG;
        $this->page["esgColors"] = $esgcolors;
    }

    public function onSaveInfo()
    {
        $array = post('arraySelected');
        $valors = explode(",",$array);

        $user = Auth::getUser();
        //dd($valors);
        $subtopics = array();
        $indicators = array();
        foreach ($valors as $v)
        {
            if (str_contains($v,'S')){
                array_push($subtopics,str_replace('S','',$v));
            }elseif (str_contains($v,'I')){
                array_push($indicators,str_replace('I','',$v));
            }
        }

        $esgPdf = new EsgPdf();
        $esgPdf["user_id"] = $user["id"];
        $esgPdf["subtopics"] = implode(',',$subtopics);
        $esgPdf["indicators"] = implode(',',$indicators);
        $esgPdf->save();

        return [
            '#generatedID' => $esgPdf["id"]
       ];
    }
}
