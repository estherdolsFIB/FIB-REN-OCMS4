<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\Governance;
use Rw\Impulsabalears\Models\GovernanceCompany;

/**
 * AccordionGobernanza Component
 */
class AccordionGobernanza extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'accordionGobernanza Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $patronatoCompanies = GovernanceCompany::where('governance_id', 1)->paginate(8);
        $comiteCompanies = GovernanceCompany::where('governance_id', 2)->get();

        $types = Governance::get();
        /*$patronatoMembers = Member::whereHas('governances', function ($query) {
            $query->where('id', 1);
        })->orderBy('role_id')
        ->paginate(8);
        $comiteMembers = Member::whereHas('governances', function ($query) {
            $query->where('id', 2);
        })->get();*/

        $this->page['patronatoCompanies'] = $patronatoCompanies;
        $this->page['comiteCompanies'] = $comiteCompanies;

        $this->page['govTypes'] = $types;
        /*$this->page['patronatoMembers'] = $patronatoMembers;
        $this->page['comiteMembers'] = $comiteMembers;*/
    }

    public function onPartialPagination()
    {
        $page = post('page');

        $patronatoCompanies = GovernanceCompany::where('governance_id', 1)->paginate(8);
        $comiteCompanies = GovernanceCompany::where('governance_id', 2)->get();

        $types = Governance::get();
        /*$patronatoMembers = Member::whereHas('governances', function ($query) {
            $query->where('id', 1);
        })->orderBy('role_id')
        ->paginate(8, $page);
        $comiteMembers = Member::whereHas('governances', function ($query) {
            $query->where('id', 2);
        })->get();*/

        $this->page['patronatoCompanies'] = $patronatoCompanies;
        $this->page['comiteCompanies'] = $comiteCompanies;

        $this->page['govTypes'] = $types;
        /*$this->page['patronatoMembers'] = $patronatoMembers;
        $this->page['comiteMembers'] = $comiteMembers;*/
    }
}
