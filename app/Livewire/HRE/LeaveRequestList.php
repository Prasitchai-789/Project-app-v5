<?php

namespace App\Livewire\HRE;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\HRE\Employee;
use Livewire\WithPagination;
use App\Models\HRE\LeaveRequest;
use Illuminate\Support\Facades\DB;
use App\Models\HRE\WebappTypeDayOff;
use Illuminate\Support\Facades\Auth;

class LeaveRequestList extends Component
{
    use WithPagination;
    public $statusFilter = 'all';
    public $perPage = 10;
    public $search = '';
    public $leaveId;
    public $employeeId;
    public $EmpID;
    public $DeptID;
    public $edit = false;
    public LeaveRequest $leaveRequest;
    public $showModal = false;
    public $deleteId;
    public $updateId;
    public $TypeDayOffID;
    public $DateStart;
    public $DateEnd;
    public $DocText;
    public $DocDate;
    public $TotalLeave;
    public $Status;
    public $EmpName;

    protected $listeners = [
        'deleteConfirmed' => 'deleteItem',
        'approveRequest' => 'approveRequest',
        'rejectRequest' => 'rejectRequest',
    ];
    public bool $isLoading = false;

    public function initLoading()
    {
        $this->isLoading = true;
    }
    public function openModal()
    {
        $this->edit = false;
        $this->showModal = true;
    }
    public function closeModal()
    {
        $this->resetInputFields();
        $this->showModal = false;
    }

    public function resetInputFields()
    {
        //
    }

    public function changeStatus()
    {
        $this->resetPage();
    }
    public function updatedSearch()
    {
        $this->changeStatus(); // เรียกเมื่อ search ถูกอัปเดต
    }

    public function confirmApprove($id)
    {
        $this->leaveId = $id;
        $leaveRequest = LeaveRequest::find($id);
        $nameId = $leaveRequest->EmpID;
        $empName = Employee::where('EmpID', '=', $nameId)->get();
        if ($leaveRequest) {
            $this->dispatch(
                'confirmApproveRequest',
                RequestId: $this->leaveId,
                title: $empName[0]->EmpName . "\n" . "ขอลา" . $leaveRequest->type->TypeDayOffName . "\n" . "   จำนวน : " . $leaveRequest->TotalLeave . " วัน",
                text: "รายละเรียด : " . $leaveRequest->DocText,
            );
        } else {
            session()->flash('error', 'Car Request not found.');
        }
    }

    public function approveRequest()
    {
        $leaveRequest = LeaveRequest::find($this->leaveId);
        if ($leaveRequest) {
            $leaveRequest->update([
                'DocStatus' => 1001,
                'DocSaveDate' => now(),
                'HRE' => Auth::user()->name,
            ]);

            session()->flash('message', 'Car Request Approved Successfully.');
        } else {
            session()->flash('error', 'Car Request not found.');
        }
    }

    public function rejectRequest()
    {
        $leaveRequest = LeaveRequest::find($this->leaveId);
        if ($leaveRequest) {
            $leaveRequest->update([
                'DocStatus' => 1002,
                'DocSaveDate' => now(),
                'HRE' => Auth::user()->name,
            ]);

            session()->flash('message', 'Car Request Rejected Successfully.');
        } else {
            session()->flash('error', 'Car Request not found.');
        }
    }

    public function render()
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
        if (Auth::user()->hasAnyRole(['developer','admin', 'admin-HRE'])) {
            $empIDs = DB::connection('sqlsrv2')->table('Webapp_Emp')
                ->where('EmpName', 'like', '%' . $this->search . '%')
                ->pluck('EmpID');
        } elseif (Auth::user()->hasAnyRole(['admin', 'admin-HRE', 'admin-ACC', 'admin-QMR', 'admin-PRO', 'admin-RPO', 'admin-MAR', 'admin-QAC', 'admin-SEC', 'admin-PUR', 'admin-MT'])) {
            $empIDs = DB::connection('sqlsrv2')->table('Webapp_Emp')
                ->where('EmpName', 'like', '%' . $this->search . '%')
                ->where('DeptID', $this->DeptID)
                ->pluck('EmpID');
        } else {
            $empIDs = DB::connection('sqlsrv2')->table('Webapp_Emp')
                ->where('EmpName', 'like', '%' . $this->search . '%')
                ->where('EmpID', $this->EmpID)
                ->pluck('EmpID');
        }


        $query = LeaveRequest::whereIn('EmpID', $empIDs)
            ->when($this->statusFilter !== 'all', function ($q) {
                $q->where('DocStatus', $this->statusFilter);
            })
            ->orderBy('DocDate', 'desc');
        $leaveTypes = WebappTypeDayOff::orderBy('TypeDayOffName', 'asc')
            ->get();

            $employees = $query->paginate($this->perPage);
        return view('livewire.hre.leave-request-list', [
            'requests' => $query->paginate($this->perPage),
            'leaveTypes' => $leaveTypes,
            'employees' => $employees
        ]);
    }

    public function confirmEdit($id)
    {
        $this->showModal = true;
        $this->edit = true;
        $this->updateId = $id;
        $leaveRequest = LeaveRequest::where('DocLeaveID', $id)->first();
        $this->TypeDayOffID = $leaveRequest->TypeDayOffID;
        $this->EmpName = $leaveRequest->employee->empTitle->EmpTitleName.$leaveRequest->employee->EmpName;
        $this->DateStart = Carbon::parse($leaveRequest->DateStart)->format('Y-m-d H:i:s');
        $this->DateEnd = Carbon::parse($leaveRequest->DateEnd)->format('Y-m-d H:i:s');
        $this->DocText = $leaveRequest->DocText;
        $this->DocDate = $leaveRequest->DocDate;
        $this->TotalLeave = $leaveRequest->TotalLeave;
        $this->Status = $leaveRequest->Status;
    }

    public function updateLeave()
    {
        $validatedData = $this->validate(
            [
                'TypeDayOffID' => 'required',
                'DateStart' => 'required',
                'DateEnd' => 'required',
                'TotalLeave' => 'required',
                'Status' => 'required',
            ]
        );
        $validatedData['DateStart'] = str_replace('T', ' ', $this->DateStart) . ':00';
        $validatedData['DateEnd'] = str_replace('T', ' ', $this->DateEnd) . ':00';

        LeaveRequest::where('DocLeaveID', $this->updateId)->update($validatedData);

        $this->dispatch(
            'alert',
            position: "center",
            icon: "success",
            title: "แก้ไขข้อมูลสำเร็จ",
            showConfirmButton: false,
            timer: 1500
        );

        $this->closeModal();
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $leaveRequest = LeaveRequest::where('DocLeaveID', $id)->first();
        $this->dispatch(
            'alertConfirmDelete',
            [
                'deleteId' => $this->deleteId,
            ]
        );
        if ($leaveRequest) {
            $this->dispatch(
                'alertConfirmDelete',
                [
                    'deleteId' => $this->deleteId,
                ]
            );
        } else {
            // จัดการกรณีที่ไม่พบผู้ใช้
            session()->flash('error', 'User not found.');
        }
    }

    public function deleteItem()
    {
        $leaveRequest = LeaveRequest::where('DocLeaveID', $this->deleteId)->first();
        if ($leaveRequest) {
            $leaveRequest->delete();
            $this->dispatch(
                'alert',
                position: "center",
                icon: "success",
                title: "ลบข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1600
            );
        } else {
            session()->flash('error', 'Computer not found.');
        }
    }

    public function generatePDF($id)
    {
        $this->leaveId = $id;
        $leave = LeaveRequest::where('DocLeaveID', $id)->first();
        if ($leave) {
            $empID = $leave->EmpID;
            $typeDayOffID = $leave->TypeDayOffID;
            $TotalLeave = $leave->TotalLeave;
            $DateStart = $leave->DateStart;
            $DateEnd = $leave->DateEnd;
        } else {
            session()->flash('error', 'Car Request not found.');
        }

        $employee = Employee::where('EmpID', $empID)->first();
        $typeDayOff = WebappTypeDayOff::where('TypeDayOffID', $typeDayOffID)->first();
        $leaveData = [
            'EmpName' => $employee->empTitle->EmpTitleName.$employee->EmpName,
            'Position' => $employee->Position,
            'DeptName' => $employee->webDept->DeptName,
            'TypeDayOffID' => $typeDayOff->TypeDayOffName,
            'mgr' => 'ผู้จัดการฝ่ายทรัพยากรบุคคล',
            'DocText' => $leave->DocText,
            'DateStart' => $DateStart,
            'DateEnd' => $DateEnd,
            'TotalLeave' => $TotalLeave,
        ];

        $this->dispatch(
            'modifyPdfLeave',
            leaveData: $leaveData
        );
    }
}
