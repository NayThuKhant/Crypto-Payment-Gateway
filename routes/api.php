<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\CustomerController;
use App\Http\Middleware\AuthenticateApp;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => [AuthenticateApp::class]], function () {
    Route::get('/app', AppController::class);

    Route::post('/customers', [CustomerController::class, 'store']);
});
