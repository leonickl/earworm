<?php

use PXP\Data\DB;
use PXP\Data\Migrations\Migration;

return new Migration(function (DB $db) {
    $db->create('spotify_sessions', [
        'access_token' => 'string not null',
        'refresh_token' => 'string not null',
        'expires_at' => 'string not null',
    ]);
});
