<?php namespace Rw\Impulsabalears\Components;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\CIHHackathon;
use Rw\Impulsabalears\Models\CIHCompany;
use Rw\Impulsabalears\Models\CIHChallenge;
use Rw\Impulsabalears\Models\CIHPhoto;

use Cms\Classes\ComponentBase;

/**
 * CIHHackathonDetail Component
 */
class CIHHackathonDetail extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'CIHHackathonDetail Component',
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

        $slug = $this->param('slug');
        $hackathon = CIHHackathon::transWhere('slug', $slug)->first();

        $this->page['hackathon'] = $hackathon;

        $innovationPartners = CIHCompany::where('type',1)->where('hackathon_id', $hackathon["id"])->get();
        $sponsors = CIHCompany::where('type',2)->where('hackathon_id', $hackathon["id"])->get();

        $this->page['innovationPartners'] = $innovationPartners;
        $this->page['sponsors'] = $sponsors;
        

        $challenges = CIHChallenge::where('hackathon_id', $hackathon["id"])->get();
        $this->page['challenges'] = $challenges;

        $photos = CIHPhoto::where('hackathon_id', $hackathon["id"])->get();
        $this->page['CIHPhotos'] = $photos;
    }
}
