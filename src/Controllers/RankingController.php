<?php

namespace App\Controllers;

use App\LocalFiles;
use App\Ranking\Artists;
use App\Ranking\Criterion;
use App\Ranking\Ranking;
use App\Ranking\Tracks;
use App\Ranking\Type;
use PXP\Http\Controllers\Controller;

class RankingController extends Controller
{
    /**
     * @param  class-string<Ranking>  $class
     */
    private function top(string $class, string $view)
    {
        $data = request()->validate(fn ($req) => [
            $req->type->enum(Type::class)->default('lifetime'),
            $req->time->string()->default(date('Y-m')),
            $req->criterion->enum(Criterion::class)->default('duration'),
            $req->limit->int()->default('50')->min(1)->max(1000),
        ]);

        $timeUnit = $data->type->timeUnit();

        $list = new $class(
            type: $data->type,
            criterion: $data->criterion,
            time: $data->time,
        )->list($data->limit);

        return view($view, [
            'list' => $list,

            'types' => Type::cases(),
            'type' => $data->type,

            'times' => isset($timeUnit) ? $timeUnit::all() : null,
            'time' => isset($timeUnit) ? $timeUnit::fromString($data->time)->toString() : null,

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
