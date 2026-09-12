<?php

namespace App\Controllers;

use PXP\Http\Controllers\Controller;
use App\Ranking\Criterion;
use App\Ranking\Tracks;
use App\Ranking\Artists;
use App\LocalFiles;

class RankingController extends Controller
{
    public function topTracks()
    {
        $data = request()->validate(fn ($req) => [
            $req->criterion->enum(Criterion::class)->nullable(),
            $req->limit->int()->nullable()->min(1)->max(1000),
        ]);

        $criterion = $data->criterion ?? Criterion::COUNT;

        $tracks = new Tracks($criterion)->list($data->limit);

        return view('top-tracks', [
            'tracks' => $tracks,

            'criteria' => Criterion::cases(),
            'criterion' => $criterion,
            'limit' => $data->limit,

            'existsLocally' => new LocalFiles()->exists(...),
        ]);
    }
}
