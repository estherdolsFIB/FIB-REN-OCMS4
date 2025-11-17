<?php namespace Rw\Impulsabalears\Controllers;

use Backend\Classes\Controller;
use BackendMenu;

class MediaPosts extends Controller
{
    public $implement = [
        'Backend\Behaviors\ListController',
        'Backend\Behaviors\FormController',
        'Backend\Behaviors\ReorderController',
        \Backend\Behaviors\ImportExportController::class
    ];

    public $listConfig = 'config_list.yaml';
    public $formConfig = 'config_form.yaml';
    public $reorderConfig = 'config_reorder.yaml';
    public $importExportConfig = 'config_import_export.yaml';

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Rw.Impulsabalears', 'rw-impulsabalears-prensa', 'rw-impulsabalears-prensa-media-posts');
    }
}
