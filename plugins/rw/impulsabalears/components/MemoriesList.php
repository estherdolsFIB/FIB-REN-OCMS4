<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\Memory;

/**
 * MemoriesList Component
 */
class MemoriesList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'memoriesList Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $memories = Memory::get();

        $this->page['memories'] = $memories;
        $this->page['current_memory'] = $memories->first();
    }
}
