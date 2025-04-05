<?php

namespace App\Http\Controllers;

abstract class Controller
{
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

    public function carRequest()
    {
        return view('car.car-request-index');
    }
}
