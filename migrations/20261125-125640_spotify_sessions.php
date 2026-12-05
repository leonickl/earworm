<?php

use PXP\Data\DB;
use PXP\Data\Migrations\Migration;

return new Migration(function (DB $db) {
    $db->create('spotify_sessions', [
        'access_token' => 'text not null',
        'refresh_token' => 'text not null',
        'expires_at' => 'text not null',
    ]);
});
