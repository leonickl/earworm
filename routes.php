<?php

use App\Controllers\ExampleController;
use PXP\Router\Route;
use PXP\Http\Controllers\AssetController;

Route::get('/')->do(MainController::class, 'main');

Route::get('/top')->do(TopController::class, 'top');

Route::get('/import')->do(ImportController::class, 'form');
Route::post('/import')->do(ImportController::class, 'store');

Route::get('/css/{file}')->do(AssetController::class, 'css')->name('css');
