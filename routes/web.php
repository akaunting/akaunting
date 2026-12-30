<?php

use Illuminate\Support\Facades\Route;
use Livewire\Livewire;

/**
 * 'web' middleware applied to all routes
 *
 * @see \App\Providers\Route::mapWebRoutes
 */

 Livewire::setScriptRoute(function ($handle) {
    $base = request()->getBasePath();

    return Route::get($base . '/vendor/livewire/livewire/dist/livewire.min.js', $handle);
});

// The page that serviceworker.js shows when there is no connection
Route::view('pwa/offline', 'errors.offline')->name('pwa.offline');

// The shortcuts of manifest.json, which have no company in their address
Route::group(['as' => 'shortcuts.', 'middleware' => ['auth', 'auth.disabled']], function () {
    Route::get('sales/invoices/create', 'Common\Shortcuts@open')->defaults('page', 'invoices.create')->name('invoices');
    Route::get('purchases/bills/create', 'Common\Shortcuts@open')->defaults('page', 'bills.create')->name('bills');
    Route::get('banking/transactions/create', 'Common\Shortcuts@open')->defaults('page', 'transactions.create')->name('transactions');
});
