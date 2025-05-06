<?php

namespace App\Http\Controllers\GL;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GLController extends Controller
{
    public function reportGL()
    {
        return view('gl.report-gl-index');
    }
}
