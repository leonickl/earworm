<?php

use PXP\Data\DB;
use PXP\Data\Migrations\Migration;

return new Migration(function (DB $db) {
    $db->create('history_navidrome', [
        'time' => 'text not null',
        'duration' => 'int not null',
        'title' => 'text not null',
        'artist' => 'text not null',
    ]);

    $db->sql(<<<'SQL'
        create unique index if not exists
        unique_history_navidrome on
        history_navidrome(time, title, artist)
    SQL);
});
