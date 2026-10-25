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

$db->sql(<<<'SQL'
    create unique index if not exists
    unique_history_spotify_extended_item on
    history_spotify_extended(time, title, artist)
SQL);

$db->create('history_spotify', [
    'time' => 'string not null',
    'duration' => 'int not null',
    'title' => 'string not null',
    'artist' => 'string not null',
]);

$db->sql(<<<'SQL'
    create unique index if not exists
    unique_history_spotify_item on
    history_spotify(time, title, artist)
SQL);

$db->create('history_navidrome', [
    'time' => 'string not null',
    'duration' => 'int not null',
    'title' => 'string not null',
    'artist' => 'string not null',
]);

$db->sql(<<<'SQL'
    create unique index if not exists
    unique_history_navidrome on
    history_navidrome(time, title, artist)
SQL);

$db->create('history_wavio', [
    'time' => 'string not null',
    'duration' => 'int not null',
    'title' => 'string not null',
    'artist' => 'string not null',
]);

$db->sql(<<<'SQL'
    create unique index if not exists
    unique_history_wavio on
    history_wavio(time, title, artist)
SQL);

$db->create('spotify_aliases', [
    'spotify_title' => 'string not null',
    'spotify_artist' => 'string not null',
    'local_title' => 'string not null',
    'local_artist' => 'string not null',
]);

$db->sql(<<<'SQL'
    create view if not exists history (
        source, id, time, duration, title, artist,
        created_at, modified_at, deleted_at
    ) as
    select * from (
        -- navidrome history as it is
        select 'navidrome' as source, id,
            time, duration, title, artist,
            created_at, modified_at, deleted_at
        from history_navidrome

        union

        -- wavio history as it is
        select 'wavio' as source, id,
            time, duration, title, artist,
            created_at, modified_at, deleted_at
        from history_wavio

        union

        -- extended spotify history considering aliases
        select 'spotify_extended' as source, hist.id,
            hist.time, hist.duration,
            coalesce(ali.local_title, hist.title) as title,
            coalesce(ali.local_artist, hist.artist) as artist,
            hist.created_at, hist.modified_at, hist.deleted_at
        from history_spotify_extended as hist
        left join spotify_aliases as ali
        on hist.title = ali.spotify_title and hist.artist = ali.spotify_artist

        union

        -- spotify api history considering aliases and skip
        -- those already in extended history table
        select 'spotify' as source, hist.id,
            hist.time, hist.duration,
            coalesce(ali.local_title, hist.title) as title,
            coalesce(ali.local_artist, hist.artist) as artist,
            hist.created_at, hist.modified_at, hist.deleted_at
        from (
            select * from history_spotify where time not in (
                select time from history_spotify_extended
            )
        ) as hist
        left join spotify_aliases as ali
        on hist.title = ali.spotify_title and hist.artist = ali.spotify_artist
    ) as sub
    where artist not in (select artist from blacklist_artists)
SQL);

$db->create('users', [
    'email' => 'text not null',
    'password_hash' => 'text not null',
    'role' => 'int not null default 0',
    'name' => "string not null default ''",
    'verified' => 'int not null default 0',
]);

$db->sql(<<<'SQL'
    create unique index if not exists
    unique_users_email on users(email)
SQL);

$db->create('verification_link', [
    'token' => 'string not null',
    'user_id' => 'int references user(id)',
]);

$db->create('blacklist_artists', [
    'artist' => 'string not null',
]);

$db->create('spotify_sessions', [
    'access_token' => 'string not null',
    'refresh_token' => 'string not null',
    'expires_at' => 'string not null',
]);
