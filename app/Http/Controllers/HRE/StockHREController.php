<?php

namespace App\Http\Controllers\HRE;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StockHREController extends Controller
{
    public function stockCard()
    {
        return view('hre.stock-card-index');
    }

    public function stockReport()
    {
        return view('hre.report-index');
    }

    public function material()
    {
        return view('hre.material-index');
    }
}
