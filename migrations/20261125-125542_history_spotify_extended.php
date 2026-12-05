<?php

use PXP\Data\DB;
use PXP\Data\Migrations\Migration;

return new Migration(function (DB $db) {
    $db->create('history_spotify_extended', [
        'time' => 'text not null',
        'duration' => 'int not null',
        'title' => 'text not null',
        'artist' => 'text not null',
        'skipped' => 'boolean not null',
    ]);

    $db->sql(<<<'SQL'
        create unique index if not exists
        unique_history_spotify_extended_item on
        history_spotify_extended(time, title, artist)
    SQL);
});
