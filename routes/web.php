<?php

use Illuminate\Support\Facades\Route;
use Tigusigalpa\VTBID\Http\Controllers\VTBIDController;

$prefix = config('vtbid.routes.prefix', 'auth/vtb');
$middleware = config('vtbid.routes.middleware', ['web']);

Route::prefix($prefix)
    ->middleware($middleware)
    ->group(function () {
        Route::get('/redirect', [VTBIDController::class, 'redirect'])->name('vtbid.redirect');
        Route::get('/callback', [VTBIDController::class, 'callback'])->name('vtbid.callback');
    });
