<?php

use PXP\Data\DB;

require __DIR__.'/vendor/autoload.php';

$db = DB::init();

$db->create('history_spotify_extended', [
    'time' => 'string not null',
    'duration' => 'int not null',
    'title' => 'string not null',
    'artist' => 'string not null',
    'skipped' => 'boolean not null',
]);

$db->sql('create unique index if not exists '.
    'unique_history_spotify_extended_item on '.
    'history_spotify_extended(time, title, artist)');

$db->create('history_navidrome', [
    'time' => 'string not null',
    'duration' => 'int not null',
    'title' => 'string not null',
    'artist' => 'string not null',
]);

$db->sql('create unique index if not exists '.
    'unique_history_navidrome on '.
    'history_navidrome(time, title, artist)');

$db->create('spotify_aliases', [
    'spotify_title' => 'string not null',
    'spotify_artist' => 'string not null',
    'local_title' => 'string not null',
    'local_artist' => 'string not null',
]);

$db->sql('create view if not exists history (time, duration, title, artist, created_at, modified_at, deleted_at) '.
    'as select time, duration, title, artist, created_at, modified_at, deleted_at from history_navidrome '.
    'union select time, duration, title, artist, created_at, modified_at, deleted_at from history_spotify_extended');
