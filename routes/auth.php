<?php

use Illuminate\Support\Facades\Route;

/**
 * 'user' middleware applied to all routes
 *
 * The pages of a logged in user who is not in a company yet
 *
 * @see \App\Providers\Route::mapAuthRoutes
 */

Route::group(['as' => 'auth.', 'prefix' => 'auth'], function () {
    Route::get('companies', 'Auth\Companies@index')->name('companies.index');
    Route::post('companies/default', 'Auth\Companies@default')->name('companies.default');

    Route::get('logout', 'Auth\Login@destroy')->name('logout');
});

Route::get('{company_id}/open', 'Auth\Companies@open')
    ->whereNumber('company_id')
    ->middleware(['company.identify', 'bindings'])
    ->name('companies.open');
