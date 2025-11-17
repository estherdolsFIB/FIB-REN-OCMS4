<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\Quote;

/**
 * QuotesUs Component
 */
class QuotesUs extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'quotesUs Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $quotes = Quote::get();

        $this->page['quotes'] = $quotes;
    }
}
