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
}
