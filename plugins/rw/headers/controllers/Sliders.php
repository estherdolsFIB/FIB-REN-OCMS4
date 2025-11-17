<?php namespace RW\Headers\Controllers;

use Backend\Classes\Controller;
use BackendMenu;

class Sliders extends Controller
{
    public $implement = [
        'Backend\Behaviors\ListController',
        'Backend\Behaviors\FormController',
        'Backend\Behaviors\RelationController',

        'Rw\Utils\Behaviors\SortableRelationsController'
    ];

    public $listConfig = 'config_list.yaml';
    public $formConfig = 'config_form.yaml';
    public $relationConfig = 'config_relation.yaml';
    public $sortableRelationsConfig = 'config_sortable_relations.yaml';

    public $requiredPermissions = [
        'rw-headers-sliders'
    ];

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('RW.Headers', 'main-headers', 'inner-sliders');
    }
}
