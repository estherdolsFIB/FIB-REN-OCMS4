<?php namespace fib\Ren;

use System\Classes\PluginBase;

/**
 * Plugin class
 */
class Plugin extends PluginBase
{
    /**
     * register method, called when the plugin is first registered.
     */
    public function register()
    {
    }

    /**
     * boot method, called right before the request route.
     */
    public function boot()
    {
    }

    /**
     * registerComponents used by the frontend.
     */
    public function registerComponents()
    {
        return [
            \Fib\Ren\Components\StaticTexts::class => 'hubStaticTexts',
            \Fib\Ren\Components\VoiceDetails::class => 'hubVoiceDetails',
            \Fib\Ren\Components\VoiceLists::class => 'hubVoiceLists',
            \Fib\Ren\Components\Apas::class => 'hubApas',
            \Fib\Ren\Components\Axes::class => 'hubAxes',
            \Fib\Ren\Components\EscaparateCasesList::class => 'hubEscaparateCasesList',
            \Fib\Ren\Components\EscaparateCaseDetail::class => 'hubEscaparateCaseDetail',
            \Fib\Ren\Components\GlossaryList::class => 'hubGlossaryList',
            \Fib\Ren\Components\MilestoneList::class => 'hubMilestoneList',
        ];
    }

    /**
     * registerSettings used by the backend.
     */
    public function registerSettings()
    {
    }
}
