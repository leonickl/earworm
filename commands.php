<?php

use App\Import;
use App\Ranking;
use PXP\Console\Command;
use App\Services\RepairService;

Command::new('import:spotify-extended', function () {
    (new Import\SpotifyExtended)->persistAll();
});

Command::new('import:spotify', function () {
    (new Import\Spotify)->persistAll();
});

Command::new('import:navidrome', function () {
    (new Import\Navidrome)->persistAll();
});

Command::new('import:wavio', function () {
    (new Import\Wavio)->persistAll();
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

Command::new('repair:albums', function () {
    $service = new RepairService;

    while ($service->repairAll());

    echo "added all missing albums\n";
});
