<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\HomeCard;
use Rw\Impulsabalears\Models\PDF;

/**
 * CardsHome Component
 */
class CardsHome extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'cardsHome Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $cards = HomeCard::active()->get();

        $this->page['cards'] = $cards;
    }
}
