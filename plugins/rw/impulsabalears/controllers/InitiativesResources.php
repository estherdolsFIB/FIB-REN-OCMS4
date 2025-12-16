<?php namespace Rw\Impulsabalears\Controllers;

use Backend;
use BackendMenu;
use Backend\Classes\Controller;

class InitiativesResources extends Controller
{
    public $implement = [
        'Backend\Behaviors\FormController',
        'Backend\Behaviors\ListController',
         \Backend\Behaviors\ReorderController::class
    ];

    public $formConfig = 'config_form.yaml';
    public $listConfig = 'config_list.yaml';
    public $reorderConfig = 'config_reorder.yaml';

    public function __construct()
    {
        parent::__construct();
       BackendMenu::setContext(
    'Rw.Impulsabalears',
    'rw-impulsabalears',
    'rw-impulsabalears-new-initiatives'
);

    }
}