<?php

use App\Controllers\ArtistController;
use App\Controllers\BlacklistController;
use App\Controllers\CoverController;
use App\Controllers\PreviewController;
use App\Controllers\ImportController;
use App\Controllers\MainController;
use App\Controllers\RankingController;
use App\Controllers\SettingsController;
use App\Controllers\SpotifyApiController;
use App\Controllers\TimelineController;
use App\Controllers\TrackController;
use PXP\Auth\Controllers\LoginController;
use PXP\Auth\Controllers\VerificationController;
use PXP\Auth\Middleware\InteractiveAuth;
use PXP\Auth\Middleware\RememberSession;
use PXP\Auth\Middleware\VerifiedEmail;
use PXP\Http\Controllers\AssetController;
use PXP\Router\Route;

Route::global()
    ->preMiddleware(RememberSession::class);

Route::get('/')->do(MainController::class, 'main')
    ->name('main');

Route::group(
    Route::get('/top')->do(RankingController::class, 'top')->name('top'),
    Route::get('/top/tracks')->do(RankingController::class, 'topTracks')->name('top.tracks'),
    Route::get('/top/artists')->do(RankingController::class, 'topArtists')->name('top.artists'),
    Route::get('/top/tracks-on-repeat')->do(RankingController::class, 'topTracksOnRepeat')->name('top.tracks.on.repeat'),

    Route::get('/timeline')->do(TimelineController::class, 'index')->name('timeline'),

    Route::get('/artists/{artist}')->do(ArtistController::class, 'show')->name('artist'),

    Route::get('/artists/{artist}/tracks/{title}')->do(TrackController::class, 'track')->name('track'),

    Route::get('/artists/{artist}/tracks/{title}/cover/{size}')->do(CoverController::class, 'cover')->name('cover'),
    Route::get('/artists/{artist}/tracks/{title}/preview')->do(PreviewController::class, 'preview')->name('preview'),

    Route::get('/settings')->do(SettingsController::class, 'index')->name('settings'),

    Route::post('/import/spotify-extended')->do(ImportController::class, 'spotifyExtended'),
    Route::post('/import/spotify')->do(ImportController::class, 'spotify'),
    Route::post('/import/navidrome')->do(ImportController::class, 'navidrome'),
    Route::post('/import/wavio')->do(ImportController::class, 'wavio'),

    Route::get('/blacklist')->do(BlacklistController::class, 'index')->name('blacklist'),
    Route::post('/blacklist/{artist}')->do(BlacklistController::class, 'add')->name('blacklist.add'),
    Route::post('/blacklist/{artist}/remove')->do(BlacklistController::class, 'remove')->name('blacklist.remove'),

    Route::get('/spotify-callback')->do(SpotifyApiController::class, 'callback')->name('spotify-redirect'),

    Route::get('/spotify/connect')->do(SpotifyApiController::class, 'connect')->name('spotify-connect'),
    Route::get('/spotify/disconnect')->do(SpotifyApiController::class, 'disconnect')->name('spotify-disconnect'),

    Route::get('/spotify/recently-played')->do(SpotifyApiController::class, 'recentlyPlayed')->name('spotify-recently-played'),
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
