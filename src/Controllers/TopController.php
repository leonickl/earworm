<?php

namespace App\Controllers;

use PXP\Http\Controllers\Controller;

class TopController extends Controller
{
    public function top()
    {
        return view('top');
    }
}
