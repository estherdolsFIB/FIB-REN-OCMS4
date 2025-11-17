<?php namespace Rw\Impulsabalears\Controllers;

use Backend\Classes\Controller;
use BackendMenu;

class AplicationContentCategories extends Controller
{
    public $implement = [
        'Backend\Behaviors\ListController',
        'Backend\Behaviors\FormController',
        'Backend\Behaviors\ReorderController'
    ];

    public $listConfig = 'config_list.yaml';
    public $formConfig = 'config_form.yaml';
    public $reorderConfig = 'config_reorder.yaml';

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Rw.Impulsabalears', 'main-menu-private', 'side-menu-content-categories');
    }
}
