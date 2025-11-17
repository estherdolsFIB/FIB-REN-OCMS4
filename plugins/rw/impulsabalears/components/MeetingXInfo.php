<?php namespace Rw\Impulsabalears\Components;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\MeetingxMember;
use Rw\Impulsabalears\Models\MeetingxPhoto;
use Rw\Impulsabalears\Models\MeetingxVideo;
use Rw\Impulsabalears\Models\MeetingxEventPhoto;
use Rw\Impulsabalears\Models\Article;

use Cms\Classes\ComponentBase;

/**
 * MeetingXInfo Component
 */
class MeetingXInfo extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'MeetingXInfo Component',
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

        $members = MeetingxMember::where('meeting','1')->get();
        $photos = MeetingxPhoto::get();
        $videos = MeetingxVideo::get();
        $eventPhotos = MeetingxEventPhoto::orderBy('sort_order', 'asc')->paginate(9);
        $articles = Article::orderBy('published_at', 'desc')->where('is_meetingx', '1')->paginate(6);/**/
  
            
        $this->page['members'] = $members;
        $this->page['photos'] = $photos;
        $this->page['eventphotos'] = $eventPhotos;
        $this->page['videos'] = $videos;
        $this->page['articles'] = $articles;
    }

    public function onPartialPagination()
    {

        $translator = Translator::instance();

        $activeLocale = $translator->getLocale();

        $members = MeetingxMember::where('meeting','1')->get();
        $photos = MeetingxPhoto::get();
        $videos = MeetingxVideo::get();
        $eventPhotos = MeetingxEventPhoto::paginate(9);
        $articles = Article::orderBy('published_at', 'desc')->where('is_meetingx', '1')->paginate(6);//
        
        
        $this->page['members'] = $members;
        $this->page['photos'] = $photos;
        $this->page['videos'] = $videos;
        $this->page['articles'] = $articles;

        $this->page['activeLocale'] = $activeLocale;
    }

    public function onPartialPaginationPhotos()
    {

        $translator = Translator::instance();

        $activeLocale = $translator->getLocale();

        $page = post('page');

        $members = MeetingxMember::where('meeting','1')->get();
        $photos = MeetingxPhoto::get();
        $videos = MeetingxVideo::get();
        $eventPhotos = MeetingxEventPhoto::paginate(9);
        $articles = Article::orderBy('published_at', 'desc')->where('is_meetingx', '1')->paginate(6);/**/

        $this->page['activeLocale'] = $activeLocale;

        $this->page['members'] = $members;
        $this->page['photos'] = $photos;
        $this->page['eventphotos'] = $eventPhotos;
        $this->page['videos'] = $videos;
        $this->page['articles'] = $articles;
    }
}
