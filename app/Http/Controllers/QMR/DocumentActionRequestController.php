<?php

namespace App\Http\Controllers\QMR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DocumentActionRequestController extends Controller
{
    public function documentAction()
    {
        return view('qmr.document-action-request-index');
    }

    public function masterList()
    {
        return view('qmr.master-list-index');
    }
}
