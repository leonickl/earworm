<?php

use App\Import\Navidrome;
use App\Import\Spotify;
use App\Import\SpotifyExtended;
use App\Ranking;
use PXP\Console\Command;

Command::new('import:spotify-extended', function () {
    new SpotifyExtended()->persistAll();
});

Command::new('import:spotify', function (?string $session_id = null) {
    if ($session_id === null) {
        exit("pass the session id (find it in the app settings)\n");
    }

    session_abort();
    session_id($session_id);
    session_start();

    new Spotify()->persistAll();
});

Command::new('import:navidrome', function () {
    new Navidrome()->persistAll();
});

Command::new('top:tracks', function (?string $criterion = null) {
    if ($criterion === null) {
        exit("enter criterion\n");
    }

    new Ranking\Tracks(Ranking\Criterion::from($criterion))->list()->dd();
});

Command::new('top:artists', function (?string $criterion = null) {
    if ($criterion === null) {
        exit("enter criterion\n");
    }

    new Ranking\Artists(Ranking\Criterion::from($criterion))->list()->dd();
});
