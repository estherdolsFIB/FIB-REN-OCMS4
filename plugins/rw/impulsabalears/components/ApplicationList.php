<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\Aplication;

/**
 * ApplicactionList Component
 */
class ApplicationList extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'ApplicationList Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        
        /*** solucions migrades amb pàgina pròpia ***/
        $solutions_migrades = Aplication::where('slug','LIKE','%-info')->get();
        foreach ($solutions_migrades as $sol)
        {
            $sol["slug"]=str_replace("-info","",$sol["slug"]);
            
        }
        /*** resta de solucions ***/
        $solutions2 = Aplication::active()->get();

        $all_solutions = $solutions_migrades->merge($solutions2);

        $solutions = $all_solutions->all();
        $this->page['solutions'] = $solutions;
    }
}
