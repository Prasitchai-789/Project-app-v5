<?php

namespace App\Http\Controllers\QAC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function Certificate()
    {
        return view('qac.certificate-index');
    }

    public function CertificateKN()
    {
        return view('qac.certificate-kn-index');
    }

    public function FfbCalculator()
    {
        return view('qac.ffa-calculator-index');
    }

    public function oilMoistureCalculator()
    {
        return view('qac.oil-moisture-calculator-index');
    }
}
