<?php

namespace App\Livewire\HRE;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\WIN\EMDept;
use App\Models\HRE\Employee;
use App\Models\HRE\Overtime;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OvertimeRequestLive extends Component
{

    public $OTDate;
    public $TimeStart = [];
    public $TimeEnd = [];
    public $TotalOT = [];
    public $TypeOTID = 1000;
    public $Remarks;
    public $employees = [];
    public $selectedDepartment;
    public $selectedEmployees = [];
    public $EmpName ;

    protected $listeners = [
        'confirmedSave' => 'confirmedSave',
        'confirmedGeneratePDF' => 'confirmedGeneratePDF'
    ];

    protected $rules = [
        'OTDate' => 'required|date',
        'TypeOTID' => 'required',
        'Remarks' => 'nullable|max:200',
        'selectedEmployees' => 'required|array|min:1',
        'TimeStart.*' => 'required|date_format:H:i',
        'TimeEnd.*' => 'required|date_format:H:i|after:TimeStart.*',
    ];

    public function calculateTotalOT($empId, $returnValue = false)
    {
        if (!isset($this->TimeStart[$empId]) || !isset($this->TimeEnd[$empId])) {
            return 0;
        }

        try {
            $startTime = \Carbon\Carbon::parse($this->TimeStart[$empId]);
            $endTime = \Carbon\Carbon::parse($this->TimeEnd[$empId]);

            if ($endTime->lessThan($startTime)) {
                $endTime->addDay();
            }

            $totalOT = round($endTime->diffInMinutes($startTime) / 60, 2);

            // อัปเดตค่าใน employees array
            foreach ($this->employees as &$employee) {
                if ($employee['EmpID'] == $empId) {
                    $employee['TotalOT'] = $totalOT;
                    break;
                }
            }

            return $returnValue ? $totalOT : null;
        } catch (\Exception $e) {
            return 0;
        }
    }


    public function mount()
    {
        $employeeUser = Auth::user();
        if ($employeeUser) {
            $employeeId = $employeeUser->emp_id;
        } else {
            $employeeId = null;
        }
        $employees = Employee::where('EmpID', $employeeId)
            ->first();
        if ($employees) {
            $this->EmpName = $employees->EmpName;
        } else {
            $this->EmpName = null;
        }
    }
    public function confirmedSave($data)
    {
        try {
            DB::beginTransaction();

            foreach ($data['selectedEmployees'] as $empId) {

                Overtime::create([
                    'OTDate' => $data['OTDate'],
                    'EmpID' => $empId,
                    'Status' => 0,
                    'Remarks' => $this->EmpName . ' - ' . now()->format('Y-m-d H:i:s'),
                    'TimeStart' => $data['TimeStart'][$empId],
                    'TimeEnd' => $data['TimeEnd'][$empId],
                    'TotalOT' => $data['TotalOTs'][$empId],
                    'TypeOTID' => $data['TypeOTID'],
                ]);
            }

            DB::commit();
            $this->resetAll();
            $this->dispatch(
                'alertLoadPDF',
                position: "center",
                icon: "success",
                title: "บันทึกข้อมูลสำเร็จ",
                showConfirmButton: false,
                timer: 1500
            );
        } catch (\Exception $e) {
            session()->flash('error', 'เกิดข้อผิดพลาด: ' . $e->getMessage());
        }
    }

    protected function resetAll()
    {
        $this->reset([
            'selectedEmployees',
            'employees',
            'TimeStart',
            'TimeEnd',
            'OTDate',
            'TypeOTID',
            'Remarks'
        ]);

        // รีเซ็ต error bags ถ้ามี
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $departments = EMDept::all();
        return view('livewire.hre.overtime-request-live', [
            'departments' => $departments,
        ]);
    }


    public function confirmedGeneratePDF($data)
    {

        $overtimeData = [];

        DB::beginTransaction();

        foreach ($data['selectedEmployees'] as $empId) {
            $employee = Employee::find($empId);
            if ($employee) {
                $overtimeData[] = [
                    'OTDate' => $data['OTDate'],
                    'EmpName' => $employee->empTitle->EmpTitleName.$employee->EmpName, // 👈 เปลี่ยนจาก EmpID เป็นชื่อ
                    'EmpDept' => $employee->webDept->DeptName, // 👈 เปลี่ยนจาก EmpID เป็นชื่อ
                    'TimeStart' => $data['TimeStart'][$empId],
                    'TimeEnd' => $data['TimeEnd'][$empId],
                    'TotalOT' => $data['TotalOTs'][$empId],
                    'TypeOTID' => $data['TypeOTID'],
                ];
            }
        }

        DB::commit();
        $this->dispatch('modifyPdfOT', overtimeData: $overtimeData);

    }
}
