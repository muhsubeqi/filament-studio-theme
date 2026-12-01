<?php

namespace Muhsubeqi\FilamentStudioTheme;

use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Support\ServiceProvider;

class StudioThemeServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'filament-studio-theme');

        FilamentAsset::register([
            Css::make('studio-theme', __DIR__.'/../resources/css/studio-theme.css'),
        ], package: 'muhsubeqi/filament-studio-theme');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../resources/css/studio-theme.css' => resource_path('css/filament/studio-theme.css'),
            ], 'studio-theme-css');

            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/filament-studio-theme'),
            ], 'studio-theme-views');
        }
    }
}
