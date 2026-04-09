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
            \Fib\Ren\Components\AdhesionForm::class => 'hubAdhesionForm',
        ];
    }

    /**
     * registerNavigation used by the backend.
     */
    public function registerNavigation()
    {
        return [
            'statictexts' => [
                'label'       => 'Textos Estáticos',
                'url'         => \Backend::url('fib/ren/statictexts'),
                'icon'        => 'icon-pencil',
                'permissions' => ['fib.ren.access'],
                'order'       => 100,
            ],
            'voices' => [
                'label'       => 'Voces Circulares',
                'url'         => \Backend::url('fib/ren/voices'),
                'icon'        => 'icon-bullhorn',
                'permissions' => ['fib.ren.access'],
                'order'       => 200,
                'sideMenu'    => [
                    'voices-list' => [
                        'label'       => 'Voces',
                        'url'         => \Backend::url('fib/ren/voices'),
                        'icon'        => 'icon-space-shuttle',
                        'permissions' => ['fib.ren.access'],
                    ],
                    'voices-questions' => [
                        'label'       => 'Preguntas voces',
                        'url'         => \Backend::url('fib/ren/voicesquestions'),
                        'icon'        => 'icon-star',
                        'permissions' => ['fib.ren.access'],
                    ],
                ],
            ],
            'companies' => [
                'label'       => 'Empresas',
                'url'         => \Backend::url('fib/ren/companies'),
                'icon'        => 'icon-building',
                'permissions' => ['fib.ren.access'],
                'order'       => 300,
            ],
            'pildoraslist' => [
                'label'       => 'Píldoras',
                'url'         => \Backend::url('fib/ren/rencases'),
                'icon'        => 'icon-bolt',
                'permissions' => ['fib.ren.access'],
                'order'       => 400,
                'sideMenu'    => [
                    'apas' => [
                        'label'       => 'APAs',
                        'url'         => \Backend::url('fib/ren/apas'),
                        'icon'        => 'icon-smile-o',
                        'permissions' => ['fib.ren.access'],
                    ],
                    'axes' => [
                        'label'       => 'Ejes',
                        'url'         => \Backend::url('fib/ren/axes'),
                        'icon'        => 'icon-stethoscope',
                        'permissions' => ['fib.ren.access'],
                    ],
                    'cases' => [
                        'label'       => 'Píldoras',
                        'url'         => \Backend::url('fib/ren/rencases'),
                        'icon'        => 'icon-thumb-tack',
                        'permissions' => ['fib.ren.access'],
                    ],
                ],
            ],
            'glosario' => [
                'label'       => 'Glosario',
                'url'         => \Backend::url('fib/ren/glossaryterms'),
                'icon'        => 'icon-file-word-o',
                'permissions' => ['fib.ren.access'],
                'order'       => 500,
            ],
            'milestones' => [
                'label'       => 'Hitos',
                'url'         => \Backend::url('fib/ren/milestones'),
                'icon'        => 'icon-binoculars',
                'permissions' => ['fib.ren.access'],
                'order'       => 600,
            ],
            'adds' => [
                'label'       => 'Adhesión',
                'url'         => \Backend::url('fib/ren/adds'),
                'icon'        => 'icon-handshake-o',
                'permissions' => ['fib.ren.access'],
                'order'       => 700,
                'sideMenu'    => [
                    'adds-list' => [
                        'label'       => 'Formularios recibidos',
                        'url'         => \Backend::url('fib/ren/adds'),
                        'icon'        => 'icon-inbox',
                        'permissions' => ['fib.ren.access'],
                    ],
                    'actors-list' => [
                        'label'       => 'Tipos de actor',
                        'url'         => \Backend::url('fib/ren/actors'),
                        'icon'        => 'icon-users',
                        'permissions' => ['fib.ren.access'],
                    ],
                    'contributions-list' => [
                        'label'       => 'Tipos de contribución',
                        'url'         => \Backend::url('fib/ren/contributions'),
                        'icon'        => 'icon-check-square-o',
                        'permissions' => ['fib.ren.access'],
                    ],
                    'aportations-list' => [
                        'label'       => 'Tipos de aportación',
                        'url'         => \Backend::url('fib/ren/aportations'),
                        'icon'        => 'icon-cubes',
                        'permissions' => ['fib.ren.access'],
                    ],
                ],
            ],
        ];
    }

    /**
     * registerSettings used by the backend.
     */
    public function registerSettings()
    {
    }
}
