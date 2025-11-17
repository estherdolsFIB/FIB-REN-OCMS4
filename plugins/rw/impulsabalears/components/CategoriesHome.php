<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\Category;
use Rw\Impulsabalears\Models\StrategicInitiative;

/**
 * CategoriesHome Component
 */
class CategoriesHome extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'categoriesHome Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $categories = StrategicInitiative::get();

        $this->page['categories'] = $categories;
    }
}
