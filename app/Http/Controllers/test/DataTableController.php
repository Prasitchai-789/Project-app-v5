<?php

namespace App\Http\Controllers\test;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DataTableController extends Controller
{
    public function dataTable()
    {
        return view('test.data-table-index');
    }

    public function employeeTable()
    {
        return view('test.employee-table-index');
    }

    public function test()
    {
        return view('test.employee-table-index');
    }
}
