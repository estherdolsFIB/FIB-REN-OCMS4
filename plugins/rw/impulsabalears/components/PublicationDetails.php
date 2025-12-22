<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\Publication;

/**
 * PublicationDetails Component
 */
class PublicationDetails extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'PublicationDetails Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $slug = $this->param('slug');
        if ($slug==null){
            $slug=$this->property('slug');
        }
        $publication = Publication::transWhere('slug', $slug)->active()->with(['tabs' => function($query) {
            $query->published();
        }])->first();

        if (is_null($publication)) {
            $this->setStatusCode(404);

            return $this->controller->run('404');
        }

        $this->page['publication'] = $publication;
    }
}
