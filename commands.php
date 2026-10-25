<?php

use App\Import\Navidrome;
use App\Import\Spotify;
use App\Import\SpotifyExtended;
use App\Import\Wavio;
use App\Ranking;
use PXP\Console\Command;

Command::new('import:spotify-extended', function () {
    new SpotifyExtended()->persistAll();
});

Command::new('import:spotify', function () {
    new Spotify()->persistAll();
});

Command::new('import:navidrome', function () {
    new Navidrome()->persistAll();
});

Command::new('import:wavio', function () {
    new Wavio()->persistAll();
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
