<?php

namespace Raikia\SeatCapitalTracker;

use Seat\Services\AbstractSeatPlugin;

class CapitalTrackerServiceProvider extends AbstractSeatPlugin
{
    public function boot()
    {
        $this->addRoutes();
        $this->addViews();
        $this->addTranslations();
        $this->loadMigrationsFrom(__DIR__ . '/database/migrations');
        $this->registerPermissions(__DIR__ . '/Config/capital-tracker.permissions.php', 'seat-capital-tracker');
    }

    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__ . '/Config/capital-tracker.sidebar.php', 'package.sidebar'
        );
    }

    public function getName(): string
    {
        return 'SeAT Capital Tracker';
    }

    public function getPackageRepositoryUrl(): string
    {
        return 'https://github.com/raikia/seat-capital-tracker';
    }

    public function getPackagistPackageName(): string
    {
        return 'seat-capital-tracker';
    }

    public function getPackagistVendorName(): string
    {
        return 'raikia';
    }

    private function addRoutes()
    {
        if (!$this->app->routesAreCached()) {
            include __DIR__ . '/Http/routes.php';
        }
    }

    private function addViews()
    {
        $this->loadViewsFrom(__DIR__ . '/resources/views', 'seat-capital-tracker');
    }

    private function addTranslations()
    {
        $this->loadTranslationsFrom(__DIR__ . '/resources/lang', 'seat-capital-tracker');
    }
}
