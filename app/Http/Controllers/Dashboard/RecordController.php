<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RecordController extends Controller
{
    public function stockRecordForm()
    {
        return view('dashboard.stock-records');
    }
    public function dashboard()
    {
        return view('dashboard.dashboard');
    }
}
