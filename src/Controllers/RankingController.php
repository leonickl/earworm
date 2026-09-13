<?php

namespace App\Controllers;

use PXP\Http\Controllers\Controller;
use App\Ranking\Criterion;
use App\Ranking\Ranking;
use App\Ranking\Tracks;
use App\Ranking\Artists;
use App\LocalFiles;

class RankingController extends Controller
{
    /**
     * @param class-string<Ranking> $class
     */
    private function top(string $class, string $view)
    {
        $data = request()->validate(fn ($req) => [
            $req->criterion->enum(Criterion::class)->default('duration'),
            $req->limit->int()->default('50')->min(1)->max(1000),
        ]);

        $list = new $class($data->criterion)->list($data->limit);

        return view($view, [
            'list' => $list,

            'criteria' => Criterion::cases(),
            'criterion' => $data->criterion,
            'limit' => $data->limit,

            'existsLocally' => new LocalFiles()->exists(...),
        ]);
    }

    public function topTracks()
    {
        return $this->top(Tracks::class, 'top-tracks');
    }

    public function topArtists()
    {
        return $this->top(Artists::class, 'top-artists');
    }
}
