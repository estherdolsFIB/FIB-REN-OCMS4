<?php namespace Rw\Impulsabalears\Controllers;

use Backend;
use BackendMenu;
use Backend\Classes\Controller;

class NewInitiatives extends Controller
{
    public $implement = [
        \Backend\Behaviors\FormController::class,
        \Backend\Behaviors\ListController::class,
        \Backend\Behaviors\RelationController::class,
        \Backend\Behaviors\ReorderController::class,
        \RW\Utils\Behaviors\SortableRelationsController::class
    ];

    public $formConfig = 'config_form.yaml';
    public $listConfig = 'config_list.yaml';
    public $relationConfig = 'config_relation.yaml';
    public $sortableRelationsConfig = 'config_sortable_relations.yaml';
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
