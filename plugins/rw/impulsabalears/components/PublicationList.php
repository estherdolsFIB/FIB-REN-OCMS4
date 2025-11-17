<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\Publication;

/**
 * PublicationList Component
 */
class PublicationList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'PublicationList Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $publications = Publication::active()->get();

        $this->page['publications'] = $publications;
    }
}
