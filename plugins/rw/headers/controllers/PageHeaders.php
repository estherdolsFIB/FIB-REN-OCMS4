<?php namespace RW\Headers\Controllers;

use Backend\Classes\Controller;
use BackendMenu;

class PageHeaders extends Controller
{
    public $implement = [
        'Backend\Behaviors\ListController',
        'Backend\Behaviors\FormController'
    ];

    public $listConfig = 'config_list.yaml';
    public $formConfig = 'config_form.yaml';

    public $requiredPermissions = [
        'rw-headers-headers'
    ];

    public $hasActive = true;

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('RW.Headers', 'main-headers', 'inner-headers');
    }
}
