<?php namespace Rw\Impulsabalears\Components;

use Carbon\Carbon;
use Cms\Classes\ComponentBase;
use Illuminate\Support\Facades\DB;
use RainLab\Translate\Classes\Translator;
use Rw\Impulsabalears\Models\Article;

/**
 * NoticiasList Component
 */
class NoticiasList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'noticiasList Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $years = Article::select(DB::raw('YEAR(published_at) as year'))->orderBy('published_at', 'desc')->where('published_at', '<=', Carbon::now()->format('Y-m-d'))->groupBy('published_at')->orderByDesc('year')->get()->pluck('year');

        $nYears = [];

        $translator = Translator::instance();

        $activeLocale = $translator->getLocale();

        foreach ($years as $year) {
            if (!in_array($year, $nYears)) {
                array_push($nYears, $year);
            }
        }

        $articles = Article::orderBy('published_at', 'desc')->where('published_at', '>', $nYears[0] - 1 . '-12-31')->paginate(12);

        $this->page['years'] = $nYears;

        $this->page['articles'] = $articles;

        $this->page['activeLocale'] = $activeLocale;
    }

    public function onChangeYear()
    {
        $years = Article::select(DB::raw('YEAR(published_at) as year'))->orderBy('published_at', 'desc')->where('published_at', '<=', Carbon::now()->format('Y-m-d'))->groupBy('published_at')->get()->pluck('year');

        $nYears = [];

        $translator = Translator::instance();

        $activeLocale = $translator->getLocale();

        foreach ($years as $year) {
            if (!in_array($year, $nYears)) {
                array_push($nYears, $year);
            }
        }

        $articles = Article::orderBy('published_at', 'desc')->whereBetween('published_at', [post('year') - 1 . '-12-31', post('year') + 1 . '-01-01'])->paginate(12);

        $this->page['years'] = $nYears;

        $this->page['articles'] = $articles;

        $this->page['activeLocale'] = $activeLocale;
    }

    public function onPartialPagination()
    {
        $years = Article::select(DB::raw('YEAR(published_at) as year'))->orderBy('published_at', 'desc')->where('published_at', '<=', Carbon::now()->format('Y-m-d'))->groupBy('published_at')->get()->pluck('year');

        $nYears = [];

        $translator = Translator::instance();

        $activeLocale = $translator->getLocale();

        foreach ($years as $year) {
            if (!in_array($year, $nYears)) {
                array_push($nYears, $year);
            }
        }

        $articles = Article::orderBy('published_at', 'desc')->whereBetween('published_at', [post('year') - 1 . '-12-31', post('year') + 1 . '-01-01'])->paginate(12);

        $this->page['years'] = $nYears;

        $this->page['articles'] = $articles;

        $this->page['activeLocale'] = $activeLocale;
    }
}
