<?php

namespace App\Http\Controllers\HRE;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Employee extends Controller
{
    public function employee()
    {
        return view('hre.employee-index');
    }

    public function timeLog()
    {
        return view('hre.time-log-index');
    }
    public function showEmployee()
    {
        return view('hre.show-employee-index');
    }

    public function employeeView($employeeViewId)
    {
        session(['employeeViewId' => $employeeViewId]);
        return view('hre.employee-view-index');
    }

    public function employeeLeave()
    {
        return view('hre.leave-request-index');
    }
    public function leaveRequestForm()
    {
        return view('hre.leave-request-form-index');
    }

    public function leaveRequestList()
    {
        return view('hre.leave-request-list-index');
    }
    public function employeeLeaveSum()
    {
        return view('hre.employee-leave-index');
    }

    public function overTimeList()
    {
        return view('hre.over-time-list-index');
    }

    public function overTimeReport()
    {
        return view('hre.over-time-report-index');
    }

    public function employeeDashboard()
    {
        return view('hre.employee-dashboard-index');
    }

    public function attendance()
    {
        return view('hre.employee-dashboard-index');
    }

}
