<?php namespace RW\Headers;

use System\Classes\PluginBase;

class Plugin extends PluginBase
{
    public $require = ['Rw.Utils'];

    public function registerComponents()
    {
        return [
            '\RW\Headers\Components\BreadcrumbDetails' => 'breadcrumbDetails',
            '\RW\Headers\Components\PageHeaderDetails' => 'pageHeaderDetails',
            '\RW\Headers\Components\PageSlider' => 'pageSlider'
        ];
    }

    public function registerSettings()
    {
    }
}
