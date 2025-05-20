<?php

namespace App\Http\Controllers\Technician;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Technician\Machinery;
use App\Models\Technician\SparePart;

class MachineryReportController extends Controller
{
    public function machinery() {
        return view('technician.machinery-index');
    }

    public function machineryReport($machineryId)
    {
        session(['machineryId' => $machineryId]);
        return view('technician.machinery-report-index', [
        ]);
    }

    public function sparePart($sparePartId)
    {
        session(['sparePartId' => $sparePartId]);
        return view('technician.spare-part-index',[
        ]);
    }

    public function listSparePart()
    {
        return view('technician.list-spare-part-index',[
        ]);
    }
}
