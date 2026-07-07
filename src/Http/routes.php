<?php

Route::group([
    'namespace' => 'Raikia\SeatCapitalTracker\Http\Controllers',
    'prefix' => 'capital-tracker',
    'middleware' => ['web', 'auth', 'can:seat-capital-tracker.view'],
], function () {
    Route::get('/', [
        'as' => 'capital-tracker.index',
        'uses' => 'CapitalTrackerController@index',
    ]);

    Route::group(['middleware' => 'can:seat-capital-tracker.settings'], function () {
        Route::get('/settings', [
            'as' => 'capital-tracker.settings',
            'uses' => 'CapitalTrackerSettingsController@index',
        ]);
        Route::get('/settings/search/corporations', [
            'as' => 'capital-tracker.settings.search.corporations',
            'uses' => 'CapitalTrackerSettingsController@searchCorporations',
        ]);
        Route::get('/settings/search/alliances', [
            'as' => 'capital-tracker.settings.search.alliances',
            'uses' => 'CapitalTrackerSettingsController@searchAlliances',
        ]);
        Route::post('/settings/entities', [
            'as' => 'capital-tracker.settings.entities.store',
            'uses' => 'CapitalTrackerSettingsController@storeEntity',
        ]);
        Route::delete('/settings/entities/{entity}', [
            'as' => 'capital-tracker.settings.entities.destroy',
            'uses' => 'CapitalTrackerSettingsController@destroyEntity',
        ]);
    });
});
