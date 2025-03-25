<?php


Route::name('license_server.')
->prefix('license-server')
->namespace('Modules\SaasLicensing\Http\Controllers\Api')
->group(function () {

    \Illuminate\Support\Facades\Route::any('validate-legacy', 'LegacyLicenseController@validateLegacy')
        ->name('validate-legacy');

});
