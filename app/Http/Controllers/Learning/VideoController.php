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

    public function learningView($id)
    {
        return view('learning.video-player-index', ['videoId' => $id]);
    }
}
