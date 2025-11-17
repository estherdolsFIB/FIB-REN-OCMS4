<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\Aplication;

/**
 * ApplicationDetails Component
 */
class ApplicationDetails extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'applicationDetails Component',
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
        
        $this->page['idDash'] = '';
        if (input('idDash')) {
            $this->page['idDash'] = input('idDash');
        }

        $solution = Aplication::transWhere('slug', $slug)->active()->first();
        if ($this->property('slug') !=null) { 
            $solution = Aplication::transWhere('slug', $slug)->first();
        }
        if (is_null($solution)) {
            $this->setStatusCode(404);

            return $this->controller->run('404');
        }

        $isMobile = preg_match("/(iPod|iPhone|iPad|iPad.*Mobile|mobile|android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
        $this->page['solution'] = $solution;
        $this->page['isMobile'] = $isMobile;
    }
}
