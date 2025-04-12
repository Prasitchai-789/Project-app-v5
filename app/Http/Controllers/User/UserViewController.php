<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserViewController extends Controller
{
    public function employeeLeaveList()
    {
        return view('user.employee-leave-list-index');
    }

    public function overtimeRequest()
    {
        return view('hre.overtime-request-index');
    }

    public function overtimeList()
    {
        return view('user.over-time-list-index');
    }
}
