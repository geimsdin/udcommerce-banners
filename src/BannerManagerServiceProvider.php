<?php

namespace Unusualdope\BannerManager;

use Illuminate\Support\ServiceProvider;
use Unusualdope\BannerManager\Services\BannerService;
use Livewire\Livewire;

class BannerManagerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(BannerService::class, function ($app) {
            return new BannerService();
        });

        $this->mergeConfigFrom(
            __DIR__ . '/../config/banner-manager.php',
            'banner-manager'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Publish config file
        $this->publishes([
            __DIR__ . '/../config/banner-manager.php' => config_path('banner-manager.php'),
        ], 'banner-manager-config');

        // Publish migrations
        $this->publishes([
            __DIR__ . '/../database/migrations/' => database_path('migrations'),
        ], 'banner-manager-migrations');

        // Publish views
        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/front/banner-manager'),
        ], 'banner-manager-views');

        // Load views
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'banner-manager');

        // Load migrations
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        // Load routes
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');

        // Register Livewire components
        Livewire::component('banner-manager.banner-group-index', \Unusualdope\BannerManager\Livewire\BannerGroupIndex::class);
        Livewire::component('banner-manager.banner-group-form', \Unusualdope\BannerManager\Livewire\BannerGroupForm::class);
        Livewire::component('banner-manager.banner-form', \Unusualdope\BannerManager\Livewire\BannerForm::class);

        // Register Blade directive
        $this->registerBladeDirective();
    }

    /**
     * Register the @cmsbanner Blade directive.
     */
    protected function registerBladeDirective(): void
    {
        $blade = $this->app['view']->getEngineResolver()->resolve('blade')->getCompiler();

        $blade->directive('cmsbanner', function ($expression) {
            return "<?php echo \Unusualdope\BannerManager\Services\BannerService::renderBanner($expression); ?>";
        });
    }
}
