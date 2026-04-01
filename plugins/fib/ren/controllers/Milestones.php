<?php namespace fib\Ren\Controllers;

use Backend;
use BackendMenu;
use Backend\Classes\Controller;

class Milestones extends Controller
{
    public $implement = [
        \Backend\Behaviors\FormController::class,
        \Backend\Behaviors\ListController::class,
        \Backend\Behaviors\ReorderController::class,
    ];

    public $formConfig = 'config_form.yaml';
    public $listConfig = 'config_list.yaml';
    public $reorderConfig = 'config_reorder.yaml';

    public $requiredPermissions = [
        'fib.ren.access' 
    ];

    public function __construct()
    {
        parent::__construct();
    }

}
