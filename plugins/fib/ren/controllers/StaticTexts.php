<?php namespace fib\Ren\Controllers;

use Backend;
use BackendMenu;
use Backend\Classes\Controller;

class StaticTexts extends Controller
{
    public $implement = [
        \Backend\Behaviors\FormController::class,
        \Backend\Behaviors\ListController::class
    ];

    public $formConfig = 'config_form.yaml';
    public $listConfig = 'config_list.yaml';

     public $requiredPermissions = [
        'fib.ren.access' 
    ];

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('fib.Ren', 'fib-ren-statictexts');
    }

}
