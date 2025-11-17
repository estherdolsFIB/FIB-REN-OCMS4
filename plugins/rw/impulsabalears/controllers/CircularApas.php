<?php namespace Rw\Impulsabalears\Controllers;

use Backend\Classes\Controller;
use BackendMenu;

class CircularApas extends Controller
{
    public $implement = [        'Backend\Behaviors\ListController',        'Backend\Behaviors\FormController'    ];
    
    public $listConfig = 'config_list.yaml';
    public $formConfig = 'config_form.yaml';

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Rw.Impulsabalears', 'main-menu-circular', 'side-menu-circular-apas');
    }
}
