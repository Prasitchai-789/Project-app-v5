<?php

namespace App\Http\Controllers\Asset;

use App\Models\Asset\Asset;
use Illuminate\Http\Request;
use App\Models\Asset\Computer;
use App\Http\Controllers\Controller;

class AssetController extends Controller
{
    public function asset() {
        return view('asset.asset-index');
    }

    public function computer() {
        return view('asset.computer-index');
    }
    public function windows() {
        return view('asset.windows-index');
    }
    public function office() {
        return view('asset.office-index');
    }

    public function assetView($assetId)
    {
        session(['assetId' => $assetId]);
        return view('asset.asset-view-index',[
        ]);
    }

    public function comView($comId)
    {
        session(['comId' => $comId]);
        return view('asset.computer-view-index',[
        ]);
    }

    public function assetInformation()
    {
        return view('asset.asset-information-index');
    }

    public function assetInformationTable()
    {
        return view('asset.asset-information-table-index');
    }
}
