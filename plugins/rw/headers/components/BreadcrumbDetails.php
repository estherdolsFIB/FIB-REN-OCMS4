<?php namespace RW\Headers\Components;

use Cms\Classes\ComponentBase;
use Cms\Classes\Page;
use Cms\Classes\Theme;
use RW\Headers\Models\Breadcrumb;
use RainLab\Translate\Classes\Translator;
use RainLab\Translate\Models\Locale;
use October\Rain\Router\Router as RainRouter;
use Url;

class BreadcrumbDetails extends ComponentBase
{
    public $breadCrumbs;
    public $richSnippet;
    private $activeTheme;

    /**
     * @return mixed
     */
    public function getRichSnippet()
    {
        return $this->richSnippet;
    }

    /**
     * @param mixed $richSnippet
     */
    public function setRichSnippet($richSnippet)
    {
        $this->richSnippet = $richSnippet;
    }

    public function componentDetails()
    {
        return [
            'name' => 'BreadcrumbDetails Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        try {
            $this->activeTheme = Theme::getActiveTheme()->getDirName();
            $page = $this->getBreadCrumbModel($this->getPage()->baseFileName);
            $breadCrumbs = $this->generateBreadcrumbs($page);
            $this->breadCrumbs = $this->page['breadCrumbs'] = $breadCrumbs;
            $this->addJs('/plugins/rw/headers/assets/frontend/js/rw.breadcrumbs.js');
        } catch (\Exception $exception) {
            \Log::error($exception->getMessage());
        }
    }

    private function getBreadCrumbModel($filename)
    {
        return Breadcrumb::with(['parentPage'])
            ->where('page', $filename)->firstOrFail();
    }

    private function generateBreadcrumbs($page, $ids = null)
    {
        $ids = $ids ?? collect();
        if ($ids->contains($page->id)) {
            return;
        }

        if (!$this->getRichSnippet()) {
            $this->setRichSnippet(collect());
        }

        $this->setRichSnippet($this->getRichSnippet()->prepend($page));
        $ids->push($page->id);
        if ($page->parentPage) {
            $page->parent = $this->generateBreadcrumbs($page->parentPage->load('parentPage'), $ids);
        }

        return $page;
    }

    private function generateRichSnippet()
    {
        if (!$pages = $this->getRichSnippet()) {
            return;
        }

        $items = null;
        $cont = 1;
        $lang = app()->getLocale();

        foreach ($pages as $page) {
            $url = \Event::fire(
                    'rw.breadcrumbs.resolveUrl',
                    [$page, $this->activeTheme, $this],
                    true
                ) ?? $this->getLocalizedUrl($page, $lang);

            $name = \Event::fire(
                    'rw.breadcrumbs.resolveName',
                    [$page, $this->activeTheme, $this],
                    true
                ) ?? $page->breadcrumb;


            $items[] = (object) [
                "@type" => "ListItem",
                "position" => $cont++,
                "item" => $url,
                "name" => $name
            ];
        }
        $ldJson = (object) [
            "@context" => "http://schema.org",
            "@type" => "BreadcrumbList",
            "itemListElement" => $items
        ];

        return json_encode($ldJson);
    }

    private function getLocalizedUrl($item, $lang)
    {
        $page = Page::load($this->activeTheme, $item->page . '.htm');

        $page->rewriteTranslatablePageUrl($lang);
        $router = new RainRouter;
        $localeUrl = $router->urlFromPattern($page->url);

        $translator = Translator::instance();

        return Url::to("/") . '/' . $translator->getPathInLocale($localeUrl, $lang);
    }

    public function onGetRichSnippet()
    {
        $res = $this->generateRichSnippet();

        return $res;
    }

    public function init()
    {
        $this->onRun();
    }
}
