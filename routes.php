<?php

use App\Controllers\MainController;
use App\Controllers\RankingController;
use App\Controllers\ImportController;
use PXP\Router\Route;
use PXP\Http\Controllers\AssetController;

Route::get('/')->do(MainController::class, 'main');

Route::get('/top/tracks')->do(RankingController::class, 'topTracks');
Route::get('/top/artists')->do(RankingController::class, 'topArtists');

Route::get('/import')->do(ImportController::class, 'form');
Route::post('/import')->do(ImportController::class, 'store');

Route::get('/css/{file}')->do(AssetController::class, 'css')->name('css');
