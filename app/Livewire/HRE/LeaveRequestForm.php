<?php

namespace App\Livewire\HRE;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\HRE\Employee;
use App\Models\HRE\LeaveRequest;
use App\Models\HRE\WebappTypeDayOff;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Notify\Telegram;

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
    public $empTitle;
    public $EmpTitleName;
    protected $listeners = [
        'generatePDF' => 'generatePDF'
    ];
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

        if (Auth::user()->hasAnyRole(['developer', 'admin-HRE'])) {
            $employees = Employee::orderBy('EmpID', 'asc')
                ->get();
        } elseif (Auth::user()->hasAnyRole(['admin', 'GM', 'admin-HRE', 'admin-ACC', 'admin-QMR', 'admin-PRO', 'admin-RPO', 'admin-MAR', 'admin-QAC', 'admin-SEC', 'admin-PUR', 'admin-MT'])) {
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
        return view(
            'livewire.hre.leave-request-form',
            [
                'leaveTypes' => $leaveTypes,
                'employees' => $employees,
            ]
        );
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
        $leaveRequest->DateEnd = $this->DateEnd = Carbon::parse($this->DateEnd)->format('Y-m-d H:i:s');
        $leaveRequest->TypeDayOffID = $this->TypeDayOffID;
        $leaveRequest->TotalLeave = $this->TotalLeave;
        $leaveRequest->DocStatus = $this->DocStatus;
        $leaveRequest->DocText = $this->DocText;
        // $leaveRequest->save();

        $message = "แจ้งขออนุญาต" .
            "\n" . "🙎‍♂️ : "  . $leaveRequest->employee->empTitle->EmpTitleName . $leaveRequest->employee->EmpName .
            "\n" . "🛄 ขอลา"  . $leaveRequest->type->TypeDayOffName . "\n "  .
            "\n" . "📆 วันที่ : " . $leaveRequest->DateStart .
            "\n" . "📆 ถึงวันที่ : " . $leaveRequest->DateEnd . "\n " .
            "\n" . "🔵 จํานวน : " . $leaveRequest->TotalLeave . " วัน \n" .
            "\n" . "📩  : " . "http://isanpalm.dyndns.info:8000/leave-list";

        // $Telegram = new Telegram();
        // if ($leaveRequest->employee->DeptID == 1012) {
        //     $Telegram->sendToTelegramITE($message);
        //     $Telegram->sendToTelegramHRE($message);
        // } elseif ($leaveRequest->employee->DeptID == 1000) {
        //     $Telegram->sendToTelegramHRE($message);
        //     $Telegram->sendToTelegramHRE($message);
        // } elseif ($leaveRequest->employee->DeptID == 1001) {
        //     $Telegram->sendToTelegramACC($message);
        //     $Telegram->sendToTelegramHRE($message);
        // } elseif ($leaveRequest->employee->DeptID == 1002) {
        //     $Telegram->sendToTelegramRPO($message);
        //     $Telegram->sendToTelegramHRE($message);
        // } elseif ($leaveRequest->employee->DeptID == 1003) {
        //     $Telegram->sendToTelegramMAR($message);
        //     $Telegram->sendToTelegramHRE($message);
        // } elseif ($leaveRequest->employee->DeptID == 1004) {
        //     $Telegram->sendToTelegramPUR($message);
        //     $Telegram->sendToTelegramHRE($message);
        // } elseif ($leaveRequest->employee->DeptID == 1005) {
        //     $Telegram->sendToTelegramQAC($message);
        //     $Telegram->sendToTelegramHRE($message);
        // } elseif ($leaveRequest->employee->DeptID == 1006) {
        //     $Telegram->sendToTelegramPRO($message);
        //     $Telegram->sendToTelegramHRE($message);
        // } elseif ($leaveRequest->employee->DeptID == 1007) {
        //     $Telegram->sendToTelegramSEC($message);
        //     $Telegram->sendToTelegramHRE($message);
        // } elseif ($leaveRequest->employee->DeptID == 1009) {
        //     $Telegram->sendToTelegramQMR($message);
        //     $Telegram->sendToTelegramHRE($message);
        // } else  {
        //     $Telegram->sendToTelegramHRE($message);
        // }

        session()->flash('message', 'ดำเนินการส่งคำขอการลา ของคุณ' . $leaveRequest->employee->EmpName . ' เรียบร้อยแล้ว');
        $this->dispatch(
            'alertLoadPDF',
            EmpID: $this->EmpID,
            DocText: $this->DocText,
            TypeDayOffID: $this->TypeDayOffID,
        );
    }

    public function resetInputFields()
    {
        $this->DateStart = '';
        $this->DateEnd = '';
        $this->TypeDayOffID = '';
        $this->DocText = '';
        $this->TotalLeave = '';
    }

    public function generatePDF()
    {
        $employee = Employee::where('EmpID', $this->EmpID)->first();
        $typeDayOff = WebappTypeDayOff::where('TypeDayOffID', $this->TypeDayOffID)->first();
        $leaveData = [
            'EmpName' => $employee->empTitle->EmpTitleName.$employee->EmpName,
            'Position' => $employee->Position,
            'DeptName' => $employee->webDept->DeptName,
            'DocText' => $this->DocText,
            'TypeDayOffID' => $typeDayOff->TypeDayOffName,
            'mgr' => 'ผู้จัดการฝ่ายทรัพยากรบุคคล',
            'TotalLeave' => $this->TotalLeave,
            'DateStart' => $this->DateStart,
            'DateEnd' => $this->DateEnd
        ];
        $this->dispatch(
            'modifyPdfLeave',
            leaveData: $leaveData
        );
    }
}
