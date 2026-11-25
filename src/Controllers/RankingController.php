<?php

namespace App\Controllers;

use App\Services\LocalFileService;
use App\Ranking\Artists;
use App\Ranking\Criterion;
use App\Ranking\Ranking;
use App\Ranking\Tracks;
use App\Ranking\TracksOnRepeat;
use App\Ranking\Type;
use PXP\Http\Controllers\Controller;

class RankingController extends Controller
{
    /**
     * @param  class-string<Ranking>  $class
     */
    private function topList(string $class, string $view)
    {
        $data = request()->validate(fn ($req) => [
            $req->type->enum(Type::class)->default('lifetime'),
            $req->time->string()->default(date('Y-m')),
            $req->criterion->enum(Criterion::class)->default('duration'),
            $req->limit->int()->default('50')->min(1)->max(1000),
        ]);

        $list = new $class(
            type: $data->type,
            criterion: $data->criterion,
            time: $data->time,
        )->list($data->limit);

        return view($view, [
            'list' => $list,

            'types' => Type::cases(),
            'type' => $data->type,

            'times' => $data->type->times(),
            'time' => $data->type->formatTime($data->time),

            'criteria' => Criterion::cases(),
            'criterion' => $data->criterion,

            'limit' => $data->limit,

            'existsLocally' => (new LocalFileService)->exists(...),
        ]);
    }

    public function topTracks()
    {
        return $this->topList(Tracks::class, 'top-tracks');
    }

    public function topArtists()
    {
        return $this->topList(Artists::class, 'top-artists');
    }

    public function topTracksOnRepeat()
    {
        return $this->topList(TracksOnRepeat::class, 'top-tracks-on-repeat');
    }

    public function top()
    {
        return view('top');
    }
}
