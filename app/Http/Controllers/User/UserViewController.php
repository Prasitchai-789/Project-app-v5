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

    public function overtimeUser()
    {
        return view('user.over-time-list-index');
    }

    public function overtimeUserAll()
    {
        return view('user.over-time-all-index');
    }
}
