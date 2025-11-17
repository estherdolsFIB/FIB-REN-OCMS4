<?php


namespace RW\Utils\Behaviors;


use App;
use Event;
use October\Rain\Extension\ExtensionBase;
use RW\Utils\Classes\ActivatableScope;
use RW\Utils\Models\DynamicSeo;

class ActivatableController extends ExtensionBase
{
    protected $controller;

    public function __construct($controller)
    {
        $this->controller = $controller;

        $this->controller->listConfig = $this->controller->mergeConfig(
            '$/rw/utils/behaviors/activatablecontroller/config_filter.yaml',
            $this->controller->listConfig
        );

        Event::listen('backend.filter.extendScopes', function ($widget) {
            $widgetController = $widget->getController();
            $modelClass = new $widgetController->listConfig->modelClass;

            $widget->addScopes([
                'is_active' => [
                    'label' => 'rw.utils::lang.fields.is_active',
                    'type' => 'switch',
                    'conditions' => [
                        $modelClass->getActiveColumn() . '<> ' . $modelClass->getActiveValue(),
                        $modelClass->getActiveColumn() . '= ' . $modelClass->getActiveValue()
                    ],
                ],
            ]);
        });
    }

}
