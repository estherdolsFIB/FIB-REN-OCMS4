<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\Content;

/**
 * ContentList Component
 */
class ContentList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'ContentList Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        if ($this->page->fileName == "aviso-legal.htm" || $this->page->fileName == "ap-aviso-legal.htm") {
            $legalContent = Content::where('type', 'legal')->firstOrfail();
        } elseif ($this->page->fileName == "politica-de-cookies.htm" || $this->page->fileName == "ap-politica-de-cookies.htm") {
            $legalContent = Content::where('type', 'politic_cookies')->firstOrfail();
        } elseif ($this->page->fileName == "politica-privacidad.htm" || $this->page->fileName == "ap-politica-privacidad.htm") {
            $legalContent = Content::where('type', 'politic')->firstOrfail();
        }elseif ($this->page->fileName == "bases-CIH.htm") {
            $legalContent = Content::where('type', 'CIH_bases')->firstOrfail();
        }

        $this->page['content'] = $legalContent->content;
    }
}
