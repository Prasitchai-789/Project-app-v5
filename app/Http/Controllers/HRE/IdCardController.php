<?php

namespace App\Http\Controllers\HRE;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class IdCardController extends Controller
{
    public function idCard()
    {
        return view('hre.id-card-index');
    }
}
