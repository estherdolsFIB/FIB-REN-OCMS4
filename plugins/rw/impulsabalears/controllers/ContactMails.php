<?php namespace Rw\Impulsabalears\Controllers;

use Backend\Classes\Controller;
use BackendMenu;
use Illuminate\Support\Facades\Event;

class ContactMails extends Controller
{
    public $implement = [        'Backend\Behaviors\ListController',        'Backend\Behaviors\FormController',        'Backend\Behaviors\ReorderController'];

    public $listConfig = 'config_list.yaml';
    public $formConfig = 'config_form.yaml';
    public $reorderConfig = 'config_reorder.yaml';

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Rw.Impulsabalears', 'rw-impulsabalears-contact', 'rw-impulsabalears-contact-mails');
    }

    //URL para mails de inscripción a eventos
    public function events()
    {
        $this->asExtension('ListController')->index();

        Event::listen(
            'backend.list.extendQuery',
            function ($listWidget, $query) {
                return $query->where('type', 'eventos');
            }
        );
    }
}
