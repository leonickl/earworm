<?php

use App\Controllers\ImportController;
use App\Controllers\MainController;
use App\Controllers\RankingController;
use PXP\Auth\Controllers\LoginController;
use PXP\Auth\Controllers\VerificationController;
use PXP\Auth\Middleware\InteractiveAuth;
use PXP\Auth\Middleware\VerifiedEmail;
use PXP\Http\Controllers\AssetController;
use PXP\Router\Route;

Route::get('/')->do(MainController::class, 'main')
    ->name('main');

Route::group(
    Route::get('/top')->do(RankingController::class, 'top')
        ->name('top'),
    Route::get('/top/tracks')->do(RankingController::class, 'topTracks')
        ->name('top.tracks'),
    Route::get('/top/artists')->do(RankingController::class, 'topArtists')
        ->name('top.artists'),
    Route::get('/top/tracks-on-repeat')->do(RankingController::class, 'topTracksOnRepeat')
        ->name('top.tracks.on.repeat'),

    Route::get('/import')->do(ImportController::class, 'form'),
    Route::post('/import')->do(ImportController::class, 'store'),
)
    ->middleware(InteractiveAuth::class)
    ->middleware(VerifiedEmail::class);

Route::get('/css/{file}')->do(AssetController::class, 'css')
    ->name('css');

// Auth

Route::get('/verify')->do(VerificationController::class, 'verify')->name('verify');

Route::get('/login')->do(LoginController::class, 'form')->name('login');
Route::post('/login')->do(LoginController::class, 'login');

Route::group(
    Route::get('/logout')->do(LoginController::class, 'logout')->name('logout'),
    Route::post('/logout')->do(LoginController::class, 'logout'),
)
    ->middleware(InteractiveAuth::class);
