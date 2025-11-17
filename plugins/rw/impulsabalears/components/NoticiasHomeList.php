<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\Article;

/**
 * NoticiasHomeList Component
 */
class NoticiasHomeList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'noticiasHomeList Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $articles = Article::orderBy('published_at', 'desc')->take(3)->get();

        $translator = Translator::instance();

        $activeLocale = $translator->getLocale();

        $this->page['articles'] = $articles;
        $this->page['activeLocale'] = $activeLocale;
    }
}
