<?php

namespace App\Livewire\HRE;

use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Livewire\Component;
use App\Models\HRE\Employee;
use App\Models\HRE\LeaveRequest;
use App\Models\HRE\WebappTypeDayOff;

class LeaveRequestForm extends Component
{
    public $employeeId;
    public $EmpID;
    public $DateStart;
    public $DateEnd;
    public $DocStatus = 1000;
    public $TypeDayOffID;
    public $TotalLeave;
    public $DocDate;
    public $DocSaveDate;
    public $DocText;
    public $HRE;
    public $DeptID;
    public function mount()
    {
        $employeeUser = Auth::user();
        if ($employeeUser) {
            $this->employeeId = $employeeUser->emp_id;
        } else {
            $this->employeeId = null;
        }
        $employees = Employee::where('EmpID', $this->employeeId)
            ->first();
        if ($employees) {
            $this->EmpID = $employees->EmpID;
            $this->DeptID = $employees->DeptID;
        } else {
            $this->EmpID = null;
        }
        $this->DateStart = date('Y-m-d\TH:i');
        $this->DateEnd = date('Y-m-d\TH:i');
        $this->TypeDayOffID = '';
    }
    public function render()
    {

        if (Auth::user()->hasAnyRole(['developer'])) {
            $employees = Employee::orderBy('EmpID', 'asc')
            ->get();
        } elseif (Auth::user()->hasAnyRole(['user-HRE', 'admin', 'GM', 'admin-HRE'])) {
            $employees = Employee::orderBy('EmpID', 'asc')
            ->where('DeptID', $this->DeptID)
            ->get();
        } else {
            $employees = Employee::orderBy('EmpID', 'asc')
            ->where('EmpID', $this->EmpID)
            ->get();
        }
        $leaveTypes = WebappTypeDayOff::orderBy('TypeDayOffName', 'asc')
            ->get();
        return view('livewire.hre.leave-request-form',
    [
            'leaveTypes' => $leaveTypes,
            'employees' => $employees,
    ]);
    }

    public function saveLeaveRequest()
    {
        $this->validate([
            'DateStart' => 'required',
            'DateEnd' => 'required',
            'TypeDayOffID' => 'required',
        ]);
        $leaveRequest = new LeaveRequest();
        $leaveRequest->DocLeaveID = LeaveRequest::max('DocLeaveID') + 1;
        $leaveRequest->DocDate = now();
        $leaveRequest->EmpID = $this->EmpID;
        $leaveRequest->DateStart = $this->DateStart = Carbon::parse($this->DateStart)->format('Y-m-d H:i:s');
        $leaveRequest->DateEnd = $this->DateStart = Carbon::parse($this->DateEnd)->format('Y-m-d H:i:s');
        $leaveRequest->TypeDayOffID = $this->TypeDayOffID;
        $leaveRequest->TotalLeave = $this->TotalLeave;
        $leaveRequest->DocStatus = $this->DocStatus;
        $leaveRequest->DocText = $this->DocText;
        $leaveRequest->save();
        session()->flash('message', 'ดำเนินการส่งคำขอการลา ของคุณ' . $leaveRequest->employee->EmpName . ' เรียบร้อยแล้ว');
        $this->dispatch(
            'alert',
            position: "center",
            icon: "success",
            title: "ส่งคำขอเรียบร้อย",
            showConfirmButton: false,
            timer: 1500
        );

        $this->resetInputFields();
    }

    public function resetInputFields()
    {
        $this->DateStart = '';
        $this->DateEnd = '';
        $this->TypeDayOffID = '';
        $this->DocText = '';
        $this->TotalLeave = '';
    }
}
