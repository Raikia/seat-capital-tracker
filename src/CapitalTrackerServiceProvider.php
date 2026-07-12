<?php

namespace Raikia\SeatCapitalTracker;

use Illuminate\Support\Facades\Event;
use Raikia\SeatCapitalTracker\Console\Commands\RefreshCapitalTrackerSnapshot;
use Raikia\SeatCapitalTracker\Database\Seeders\ScheduleSeeder;
use Raikia\SeatCapitalTracker\Listeners\SyncSeatFittingDoctrine;
use Raikia\SeatCapitalTracker\Listeners\SyncSeatFittingFit;
use Seat\Services\AbstractSeatPlugin;

class CapitalTrackerServiceProvider extends AbstractSeatPlugin
{
    public function boot()
    {
        $this->addRoutes();
        $this->addViews();
        $this->addTranslations();
        $this->addEventListeners();
        $this->loadMigrationsFrom(__DIR__ . '/database/migrations');
        $this->registerPermissions(__DIR__ . '/Config/capital-tracker.permissions.php', 'seat-capital-tracker');
        $this->registerCommands();
    }

    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__ . '/Config/capital-tracker.sidebar.php', 'package.sidebar'
        );
        require_once __DIR__ . '/database/seeders/ScheduleSeeder.php';
        $this->registerDatabaseSeeders([
            ScheduleSeeder::class,
        ]);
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

    private function addEventListeners()
    {
        if (class_exists('CryptaTech\\Seat\\Fitting\\Events\\DoctrineUpdated')) {
            Event::listen('CryptaTech\\Seat\\Fitting\\Events\\DoctrineUpdated', SyncSeatFittingDoctrine::class);
        }

        if (class_exists('CryptaTech\\Seat\\Fitting\\Events\\FittingUpdated')) {
            Event::listen('CryptaTech\\Seat\\Fitting\\Events\\FittingUpdated', SyncSeatFittingFit::class);
        }
    }

    private function registerCommands()
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                RefreshCapitalTrackerSnapshot::class,
            ]);
        }
    }
}
