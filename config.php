<?php

use PXP\Auth\Models\Identity;
use PXP\Auth\Models\User;

return [
    'title' => 'Earworm 🪱',

    'app-url' => env('APP_URL', 'http://localhost:8085'),
    'port' => env('APP_PORT', 8085),

    'css' => [
        'media',
        'colors',
        'base',
        'snippets',
        'button',
        'table',
        'notification',
        'components',
        'form',
        'mobile',
    ],

    'spotify-history-directory' => env('SPOTIFY_HISTORY_DIRECTORY'),
    'navidrome-database-file' => env('NAVIDROME_DATATBASE_FILE'),
    'navidrome-user-id' => env('NAVIDROME_USER_ID'),
    'local-music-directory' => env('LOCAL_MUSIC_DIRECTORY'),

    'modules' => [
        'auth' => 'leonickl/pxp-auth',
    ],

    'resolver' => [
        Identity::class => User::class,
    ],

    'spotify-client-id' => env('SPOTIFY_CLIENT_ID'),
    'spotify-client-secret' => env('SPOTIFY_CLIENT_SECRET'),
    'spotify-redirect-url' => env('SPOTIFY_REDIRECT_URL'),

    'wavio-export-dir' => env('WAVIO_EXPORT_DIR'),

    'timezone' => new DateTimeZone(env('TIMEZONE', 'Europe/Berlin')),
];
