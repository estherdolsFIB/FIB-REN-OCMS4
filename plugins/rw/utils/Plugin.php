<?php namespace RW\Utils;

use Illuminate\Support\Facades\Schema;
use Backend\Facades\Backend;
use Backend\Classes\Controller;
use Carbon\Carbon;
use RainLab\Blog\Models\Post;
use RW\Utils\Components\DynamicSeo;
use RW\Utils\Components\LanguageDetector;
use RW\Utils\Components\Scripts;
use RW\Utils\Components\SeoPage;
use RW\Utils\Classes\Middlewares\HttpsRedirect;
use RW\Utils\Models\Settings;
use System\Classes\PluginBase;
use Lang;
use Event;
use RW\Utils\Classes\BehaviorsRegistry;
use Backend\Facades\BackendAuth;
use System\Models\SiteDefinition;

class Plugin extends PluginBase
{
    public $require = ['RainLab.Translate'];

    public function registerComponents()
    {
        return [
            SeoPage::class => 'seoPage',
            DynamicSeo::class => 'dynamicSeo',
            Scripts::class => 'scripts',
            LanguageDetector::class => 'LanguageDetector',
        ];
    }

    public function registerSettings()
    {
        return [
            'settings' => [
                'label' => 'Web details',
                'description' => 'Manage webpage details',
                'category' => 'Web',
                'icon' => 'icon-cog',
                'class' => 'RW\Utils\Models\Settings',
                'url' => Backend::url('rw/utils/settings/update'),
                'order' => 500,
                'keywords' => 'security location',
                'permissions' => ['manage_config']
            ]
        ];
    }

    public function boot()
    {
        Schema::defaultStringLength(191);

        Event::listen('pages.builder.registerControllerBehaviors', function ($behaviorLibrary) {
            new BehaviorsRegistry($behaviorLibrary);
        }, -1);

        $this->bootWysiwygEditor();

        $this->bootMiddlewares();
        $this->bootBackendSiteFiltering();

    }

    private function bootWysiwygEditor()
    {
        Event::listen('backend.form.extendFields', function ($form) {
            if ($form->model instanceof Post && Settings::instance()->blog_richeditor) {
                $form->getField('content')->config['type'] = $form->getField('content')->config['widget'] = 'mlricheditor';
            }
        });
    }

    private function bootMiddlewares()
    {
        $this->app['Illuminate\Contracts\Http\Kernel']
            ->prependMiddleware(HttpsRedirect::class);
    }
     private function bootBackendSiteFiltering()
{
    SiteDefinition::extend(function ($model) {
        static $scopeApplied = false;

        if ($scopeApplied) {
            return;
        }

        $scopeApplied = true;

        $model->addGlobalScope('rw_utils_filter_sites_by_permission', function ($query) {
            $user = BackendAuth::getUser();

            if (!$user || $user->is_superuser) {
                return;
            }

            // Usuario solo de Impulsa -> mostrar solo FIB
            if ($user->hasPermission('fib.impulsabalears.access') && !$user->hasPermission('fib.ren.access')) {
                $query->whereIn('code', ['es', 'ca'])
                      ->where('theme', 'impulsabalears');
            }

            // Usuario solo de ren/HUB -> mostrar solo HUB
            if ($user->hasPermission('fib.ren.access') && !$user->hasPermission('fib.impulsabalears.access')) {
                $query->whereIn('code', ['es', 'ca'])
                      ->where('theme', 'fib-hub');
            }
        });
    });
}
}
