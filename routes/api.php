<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\WalletController;
use App\Http\Middleware\AuthenticateApp;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => [AuthenticateApp::class]], static function () {
    Route::get('/app', AppController::class);

    Route::post('/customers', [CustomerController::class, 'store']);

    Route::prefix('wallets')->group(function () {
        Route::get('/', [WalletController::class, 'index']);

        // Get deposit address for a specific wallet
        Route::get('/{wallet}/address', [WalletController::class, 'getAddress']);
        Route::get('/{wallet}/deposits', [WalletController::class, 'deposits']);
    });
});

Route::post('/webhook', static function () {
    return \App\Helpers\Responder::ok();
});
