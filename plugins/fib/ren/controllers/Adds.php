<?php namespace fib\Ren\Controllers;

use Backend\Classes\Controller;
use BackendMenu;

class Adds extends Controller
{
    public $implement = [
        'Backend\Behaviors\ListController',
    ];

    public $listConfig = 'config_list.yaml';

    public $requiredPermissions = [
        'fib.ren.access'
    ];

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('fib.Ren', 'adds');
    }
}
