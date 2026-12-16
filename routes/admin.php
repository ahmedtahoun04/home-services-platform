<?php

use App\Http\Controllers\Admin\PanelController;
use App\Http\Controllers\ProviderApplicationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin pages (HTML)
|--------------------------------------------------------------------------
| Loaded from bootstrap/app.php inside a group with the middleware
| web + auth + admin, the URL prefix /admin and the name prefix admin.
|
| The JSON APIs live in routes/web.php (/admin/services, /admin/bookings).
| The pages use different URLs so they never clash with those APIs.
*/

Route::get('manage-services', [PanelController::class, 'services'])->name('pages.services');
Route::post('categories', [PanelController::class, 'category'])->name('categories.store');
Route::get('applications', [PanelController::class, 'applications'])->name('applications');
Route::patch('applications/{application}', [ProviderApplicationController::class, 'decide'])->whereNumber('application')->name('applications.decide');
Route::patch('bookings/{booking}/notes', [PanelController::class, 'notes'])->name('notes');
Route::get('manage-bookings', [PanelController::class, 'dashboard'])->name('pages.bookings');
Route::get('providers', [PanelController::class, 'applications'])->name('providers.index');
Route::patch('providers/{application}', [ProviderApplicationController::class, 'decide'])->name('providers.update');
Route::put('providers/{application}/services', [ProviderApplicationController::class, 'updateServices'])->name('providers.services');
