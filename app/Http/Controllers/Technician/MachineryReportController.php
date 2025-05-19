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
        // $machinery = Machinery::findOrFail($machineryId);
        return view('technician.machinery-report-index', [
            // 'machinery' => $machinery,
        ]);
    }

    public function sparePart(Request $request,$sparePartId)
    {
        $sparePartId = SparePart::findOrFail($sparePartId);
        return view('technician.spare-part-index',[
            'sparePart' => $sparePartId,
        ]);
    }

    public function listSparePart()
    {
        return view('technician.list-spare-part-index',[
        ]);
    }
}
