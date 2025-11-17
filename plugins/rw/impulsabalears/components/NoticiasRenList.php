<?php namespace Rw\Impulsabalears\Components;

use Carbon\Carbon;
use Cms\Classes\ComponentBase;
use Illuminate\Support\Facades\DB;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\Article;

/**
 * NoticasRenList Component
 */
class NoticiasRenList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'noticiasRenList Component',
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

        $articles = Article::orderBy('published_at', 'desc')->where('is_ren', '1')->paginate(6);/**/

      
        $this->page['articles'] = $articles;

        $this->page['activeLocale'] = $activeLocale;
    }

    public function onPartialPagination()
    {

        $translator = Translator::instance();

        $activeLocale = $translator->getLocale();

        $articles = Article::orderBy('published_at', 'desc')->where('is_ren', '1')->paginate(6);//

        $this->page['articles'] = $articles;

        $this->page['activeLocale'] = $activeLocale;
    }
}
