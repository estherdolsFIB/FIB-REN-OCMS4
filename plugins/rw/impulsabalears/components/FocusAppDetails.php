<?php namespace Rw\Impulsabalears\Components;

use Cms\Classes\ComponentBase;
use Rw\Impulsabalears\Models\AplicationResource;
use Rw\Impulsabalears\Models\FocusApp;

/**
 * FocusAppDetails Component
 */
class FocusAppDetails extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'FocusAppDetails Component',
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

        $this->page['idDash'] = '';
        if (input('idDash')) {
            $this->page['idDash'] = input('idDash');
        }

        $focus = FocusApp::transWhere('slug', $slug)->active()->first();

        $resources = AplicationResource::where('focus_id', $focus->id)->get();

        if (is_null($focus)) {
            $this->setStatusCode(404);

            return $this->controller->run('404');
        }

        $isMobile = preg_match("/(iPod|iPhone|iPad|iPad.*Mobile|mobile|android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);

        $this->page['focus'] = $focus;
        $this->page['isMobile'] = $isMobile;
        $this->page['resources'] = $resources;
    }
}
