<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\Article;

/**
 * NoticiasMiniList Component
 */
class NoticiasMiniList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'noticiasMiniList Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $articles = Article::orderBy('published_at', 'desc')->take(6)->get();

        $translator = Translator::instance();

        $activeLocale = $translator->getLocale();

        $this->page['activeLocale'] = $activeLocale;

        $this->page['articles'] = $articles;
    }
}
