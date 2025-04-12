<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\HRE\Employee;
use App\Models\HRE\Overtime;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OverTimeList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';
    protected $listeners = [
        'deleteConfirmed' => 'deleteItem',
        'approveCarRequest' => 'approveCarRequest',
        'rejectCarRequest' => 'rejectCarRequest',
    ];
    public $edit = false;
    public Overtime $overtime;
    public $showModal = false;
    public $deleteId;
    public $updateId;
    public $OTDate;
    public $EmpID;
    public $TimeStart;
    public $TimeEnd;
    public $TotalOT;
    public $TypeOTID;
    public $Remarks;
    public $Status;
    public $employeeId;
    public $DeptID;
    public $search = '';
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

        if (Auth::user()->hasAnyRole(['developer'])) {
            $empIDs = DB::connection('sqlsrv2')->table('Webapp_Emp')
            ->where('EmpName', 'like', '%' . $this->search . '%')
            ->pluck('EmpID');
        } elseif (Auth::user()->hasAnyRole(['admin', 'admin-HRE','admin-ACC','admin-QMR','admin-PRO','admin-RPO','admin-MAR','admin-QAC','admin-SEC','admin-PUR','admin-MT'])) {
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
        $overtimes = Overtime::whereIn('EmpID',  $empIDs)->orderBy('OTDate', 'desc')->paginate(10);
        return view('livewire.user.over-time-list',[
            'overtimes' => $overtimes
        ]);
    }

    public function confirmEdit($id)
    {
        $this->showModal = true;
        $this->edit = true;
        $this->updateId = $id;
        $overtime = Overtime::where('OTID', $id)->first();
        $this->OTDate = $overtime->OTDate;
        $this->EmpID = $overtime->EmpID;
        $this->TimeStart = $overtime ? \Carbon\Carbon::parse($overtime->TimeStart)->format('H:i') : null;
        $this->TimeEnd = $overtime ? \Carbon\Carbon::parse($overtime->TimeEnd)->format('H:i') : null;
        $this->TotalOT = $overtime->TotalOT;
        $this->TypeOTID = $overtime->TypeOTID;
        $this->Remarks = $overtime->Remarks;
        $this->Status = $overtime->Status;
    }

    public function updateOT()
    {
        $validatedData = $this->validate(
            [
                'TimeStart' => 'required',
                'TimeEnd' => 'required',
                'TotalOT' => 'required',
                'TypeOTID' => 'required',
            ]
        );

        Overtime::where('OTID', $this->updateId)->update($validatedData);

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
        $overtime = Overtime::where('OTID', $id)->first();
        $this->dispatch(
            'alertConfirmDelete',
            [
                'deleteId' => $this->deleteId,
            ]
        );
        if ($overtime) {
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
        $overtime = Overtime::where('OTID', $this->deleteId)->first();
        if ($overtime) {
            $overtime->delete();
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
}
