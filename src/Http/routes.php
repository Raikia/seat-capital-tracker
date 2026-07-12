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
    Route::post('/fleet-helper', [
        'as' => 'capital-tracker.fleet-helper',
        'uses' => 'CapitalTrackerController@fleetHelper',
    ]);
    Route::post('/compare-fit', [
        'as' => 'capital-tracker.compare-fit',
        'uses' => 'CapitalTrackerController@compareFit',
    ]);
    Route::post('/fit', [
        'as' => 'capital-tracker.fit',
        'uses' => 'CapitalTrackerController@showFit',
    ]);

    Route::group(['middleware' => 'can:seat-capital-tracker.settings'], function () {
        Route::post('/refresh', [
            'as' => 'capital-tracker.refresh',
            'uses' => 'CapitalTrackerController@refresh',
        ]);
        Route::get('/settings', [
            'as' => 'capital-tracker.settings',
            'uses' => 'CapitalTrackerSettingsController@index',
        ]);
        Route::post('/settings/options', [
            'as' => 'capital-tracker.settings.options.update',
            'uses' => 'CapitalTrackerSettingsController@updateOptions',
        ]);
        Route::get('/settings/search/corporations', [
            'as' => 'capital-tracker.settings.search.corporations',
            'uses' => 'CapitalTrackerSettingsController@searchCorporations',
        ]);
        Route::get('/settings/search/alliances', [
            'as' => 'capital-tracker.settings.search.alliances',
            'uses' => 'CapitalTrackerSettingsController@searchAlliances',
        ]);
        Route::get('/settings/search/saved-fittings', [
            'as' => 'capital-tracker.settings.search.saved-fittings',
            'uses' => 'CapitalTrackerSettingsController@searchSavedFittings',
        ]);
        Route::get('/settings/search/seat-fitting-doctrines', [
            'as' => 'capital-tracker.settings.search.seat-fitting-doctrines',
            'uses' => 'CapitalTrackerSettingsController@searchSeatFittingDoctrines',
        ]);
        Route::get('/settings/saved-fittings/{fittingId}', [
            'as' => 'capital-tracker.settings.saved-fittings.show',
            'uses' => 'CapitalTrackerSettingsController@showSavedFitting',
        ]);
        Route::post('/settings/entities', [
            'as' => 'capital-tracker.settings.entities.store',
            'uses' => 'CapitalTrackerSettingsController@storeEntity',
        ]);
        Route::delete('/settings/entities/{entity}', [
            'as' => 'capital-tracker.settings.entities.destroy',
            'uses' => 'CapitalTrackerSettingsController@destroyEntity',
        ]);
        Route::post('/settings/seat-fitting-doctrines', [
            'as' => 'capital-tracker.settings.seat-fitting-doctrines.store',
            'uses' => 'CapitalTrackerSettingsController@linkSeatFittingDoctrine',
        ]);
        Route::delete('/settings/seat-fitting-doctrines/{linkedDoctrine}', [
            'as' => 'capital-tracker.settings.seat-fitting-doctrines.destroy',
            'uses' => 'CapitalTrackerSettingsController@unlinkSeatFittingDoctrine',
        ]);
        Route::post('/settings/doctrine-fits', [
            'as' => 'capital-tracker.settings.doctrine-fits.store',
            'uses' => 'CapitalTrackerSettingsController@storeDoctrineFit',
        ]);
        Route::put('/settings/doctrine-fits/{doctrineFit}', [
            'as' => 'capital-tracker.settings.doctrine-fits.update',
            'uses' => 'CapitalTrackerSettingsController@updateDoctrineFit',
        ]);
        Route::delete('/settings/doctrine-fits/{doctrineFit}', [
            'as' => 'capital-tracker.settings.doctrine-fits.destroy',
            'uses' => 'CapitalTrackerSettingsController@destroyDoctrineFit',
        ]);
    });
});
