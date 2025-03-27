<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReportAllController extends Controller
{
    public function reportAll()
    {
        return view('dashboard.report-all-index');
    }
}
