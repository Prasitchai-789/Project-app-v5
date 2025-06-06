<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function learning()
    {
        return view('learning.video-list-index');
    }
    public function learningForm()
    {
        return view('learning.video-form-index');
    }

    public function learningPalm()
    {
        return view('learning.video-palm-index');
    }
}
