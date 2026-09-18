<?php

use App\Controllers\ImportController;
use App\Controllers\MainController;
use App\Controllers\RankingController;
use PXP\Http\Controllers\AssetController;
use PXP\Router\Route;

Route::get('/')->do(MainController::class, 'main');

Route::get('/top')->do(RankingController::class, 'top')->name('top');
Route::get('/top/tracks')->do(RankingController::class, 'topTracks')->name('top.tracks');
Route::get('/top/artists')->do(RankingController::class, 'topArtists')->name('top.artists');
Route::get('/top/tracks-on-repeat')->do(RankingController::class, 'topTracksOnRepeat')->name('top.tracks.on.repeat');

Route::get('/import')->do(ImportController::class, 'form');
Route::post('/import')->do(ImportController::class, 'store');

Route::get('/css/{file}')->do(AssetController::class, 'css')->name('css');
