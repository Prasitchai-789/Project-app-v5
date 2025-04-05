<?php

namespace App\Livewire\HRE;

use Livewire\Component;
use App\Models\HRE\Employee;
use Livewire\WithPagination;
use App\Models\HRE\LeaveRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class LeaveRequestList extends Component
{
    use WithPagination;
    public $statusFilter = 'all';
    public $perPage = 10;
    public $search = '';
    public $leaveId ;

    protected $listeners = [
        'deleteConfirmed' => 'deleteItem',
        'approveRequest' => 'approveRequest',
        'rejectRequest' => 'rejectRequest',
    ];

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
                title: $empName[0]->EmpName . "\n" . "ขออนุญาตลา : " . $leaveRequest->type->TypeDayOffName,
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
        $empIDs = DB::connection('sqlsrv2')->table('Webapp_Emp')
            ->where('EmpName', 'like', '%' . $this->search . '%')
            ->pluck('EmpID');

        $query = LeaveRequest::whereIn('EmpID', $empIDs)
            ->when($this->statusFilter !== 'all', function ($q) {
                $q->where('DocStatus', $this->statusFilter);
            })
            ->orderBy('DocDate', 'desc');


        return view('livewire.hre.leave-request-list', [
            'requests' => $query->paginate($this->perPage)
        ]);
    }
}
