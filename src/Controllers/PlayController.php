<?php

namespace App\Controllers;

use PXP\Http\Controllers\Controller;
use App\Models\Item;
use PXP\Exceptions\ModelNotFoundException;

class PlayController extends Controller
{
    public function track(string $source, int $play)
    {
        $track = Item::select('title', 'artist')
            ->where('source', '=', $source)
            ->where('id', '=', $play)
            ->get()
            ->first();

        if ($track === null) {
            throw new ModelNotFoundException("history item '$source.$play'");
        }

        return view('track', [
            'track' => $track,
        ]);
    }
}