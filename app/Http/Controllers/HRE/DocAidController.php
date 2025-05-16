<?php

namespace App\Http\Controllers\HRE;

use Illuminate\Http\Request;
use App\Models\HRE\DocumentAid;
use App\Http\Controllers\Controller;

class DocAidController extends Controller
{
    public $date_out;
    public function docAid()
    {
        return view('hre.document-aid-index',);
    }
    public function cardAid()
    {
        return view('hre.card-aid-index',);
    }

    public function showDetail($detailId)
{
    session(['detailId' => $detailId]);
    
    // ส่งตัวแปร $card ไปยัง view 'hre.aid-detail-index'
    return view('hre.aid-detail-index');
}


}
