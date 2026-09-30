<?php

namespace App\Controllers;

use App\Models\Item;
use PXP\Http\Controllers\Controller;

class TimelineController extends Controller
{
    public function index()
    {
        $data = request()->validate(fn ($req) => [
            $req->offset->int()->default(0)->min(0),
            $req->length->int()->default(10)->min(5)->max(1000),
        ]);

        return view('timeline', [
            'length' => $data->length,
            'offset' => $data->offset,
            'plays' => Item::select('source', 'id', 'time', 'title', 'artist')
                ->order('time', desc: true)->limit($data->length, offset: $data->offset)
                ->get(),
        ]);
    }
}
