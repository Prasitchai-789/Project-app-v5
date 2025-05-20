<?php

namespace App\Livewire\HRE;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\HRE\Employee;
use App\Models\HRE\Overtime;
use Illuminate\Validation\ValidationException;

class SelectedEmployees extends Component
{
    public $selectedEmployees = [];
    public $employees = [];
    public $TimeStart = [];
    public $TimeEnd = [];
    public $TotalOT = [];
    public $OTDate;
    public $TypeOTID = 1000;
    public $employeeTimeData = [];


    protected $listeners = [
        'employeesSelected' => 'updateSelectedEmployees',
        'generatePDF' => 'generatePDF',
    ];

    // public function mount()
    // {
    //     $this->employees = collect(); // เริ่มต้นด้วย Collection ว่าง
    //     foreach ($this->selectedEmployees as $empId) {
    //         if (!isset($this->TimeStart[$empId])) {
    //             $this->TimeStart[$empId] = '';
    //         }
    //         if (!isset($this->TimeEnd[$empId])) {
    //             $this->TimeEnd[$empId] = '';
    //         }
    //         if (!isset($this->TotalOT[$empId])) {
    //             $this->TotalOT[$empId] = '';
    //         }
    //     }
    // }
    public function calculateTotalOT($empId)
    {
        if (
            empty($this->employeeTimeData[$empId]['TimeStart']) ||
            empty($this->employeeTimeData[$empId]['TimeEnd'])
        ) {
            $this->employeeTimeData[$empId]['TotalOT'] = '';
            return;
        }

        try {
            $start = Carbon::parse($this->employeeTimeData[$empId]['TimeStart']);
            $end = Carbon::parse($this->employeeTimeData[$empId]['TimeEnd']);

            if ($end->lt($start)) {
                $end->addDay();
            }

            $totalHours = $start->diffInMinutes($end) / 60;
            $this->employeeTimeData[$empId]['TotalOT'] = number_format($totalHours, 2);
        } catch (\Exception $e) {
            $this->employeeTimeData[$empId]['TotalOT'] = '';
        }
    }

    public function updateSelectedEmployees($selectedEmployees)
    {
        $previousSelection = $this->selectedEmployees;
        $this->selectedEmployees = $selectedEmployees;

        // เคลียร์ข้อมูลของพนักงานที่ถูกเอาออก
        // foreach (array_diff($previousSelection, $selectedEmployees) as $empId) {
        //     unset($this->employeeTimeData[$empId]);
        // }

        // // เตรียมโครงสร้างข้อมูลสำหรับพนักงานใหม่
        // foreach ($selectedEmployees as $empId) {
        //     if (!isset($this->employeeTimeData[$empId])) {
        //         $this->employeeTimeData[$empId] = [
        //             'TimeStart' => '',
        //             'TimeEnd' => '',
        //             'TotalOT' => ''
        //         ];
        //     }
        // }

        // $this->employees = Employee::whereIn('EmpID', $selectedEmployees)
        //     // ->orderBy('EmpID')
        //     ->get();

        $this->employees = Employee::whereIn('EmpID', $selectedEmployees)->get();

        // สร้าง associative array ให้ key เป็น EmpID เพื่อให้เรียงได้ง่าย
        $employeesById = $this->employees->keyBy('EmpID');

        // สร้าง collection หรือ array ใหม่เรียงตามลำดับ $selectedEmployees
        $this->employees = collect();

        foreach ($selectedEmployees as $empId) {
            if (isset($employeesById[$empId])) {
                $this->employees->push($employeesById[$empId]);
            }
        }
    }


    public function removeEmployee($employeeId)
    {
        $this->selectedEmployees = array_values(array_diff($this->selectedEmployees, [$employeeId]));
        unset($this->employeeTimeData[$employeeId]);
        $this->employees = Employee::whereIn('EmpID', $this->selectedEmployees)->get();
        $this->dispatch('employeeRemoved', $employeeId);
    }



    public function saveOvertime()
    {
        $this->validate([
            'OTDate' => 'required|date',
            'TypeOTID' => 'required|numeric',
            'selectedEmployees' => 'required|array|min:1',
        ]);

        // Validate ข้อมูลเวลาของแต่ละพนักงาน
        foreach ($this->selectedEmployees as $empId) {
            if (empty($this->employeeTimeData[$empId]['TimeStart'] ?? null)) {
                throw ValidationException::withMessages([
                    'employeeTimeData.' . $empId . '.TimeStart' => 'กรุณากรอกเวลาเริ่มงานสำหรับพนักงาน ' . $empId
                ]);
            }
            if (empty($this->employeeTimeData[$empId]['TimeEnd'] ?? null)) {
                throw ValidationException::withMessages([
                    'employeeTimeData.' . $empId . '.TimeEnd' => 'กรุณากรอกเวลาเลิกงานสำหรับพนักงาน ' . $empId
                ]);
            }
            if (empty($this->employeeTimeData[$empId]['TotalOT'] ?? null)) {
                throw ValidationException::withMessages([
                    'employeeTimeData.' . $empId . '.TotalOT' => 'กรุณากรอกจำนวนโอทีสำหรับพนักงาน ' . $empId
                ]);
            }
        }

        // เตรียมข้อมูล associative arrays ที่ key เป็น EmpID
        $timeStart = [];
        $timeEnd = [];
        $totalOT = [];

        foreach ($this->selectedEmployees as $empId) {
            $timeStart[$empId] = $this->employeeTimeData[$empId]['TimeStart'];
            $timeEnd[$empId] = $this->employeeTimeData[$empId]['TimeEnd'];
            $totalOT[$empId] = $this->employeeTimeData[$empId]['TotalOT'];
        }

        $data = [
            'selectedEmployees' => $this->selectedEmployees,
            'OTDate' => $this->OTDate,
            'TypeOTID' => $this->TypeOTID,
            'TimeStart' => $timeStart,
            'TimeEnd' => $timeEnd,
            'TotalOT' => $totalOT,
        ];

        foreach ($this->selectedEmployees as $empId) {
            if (!isset($this->employeeTimeData[$empId])) {
                throw ValidationException::withMessages([
                    'employeeTimeData' => 'ข้อมูลเวลาของพนักงาน ' . $empId . ' ไม่ครบ'
                ]);
            }
        }

        $this->dispatch('confirmedSave', $data);
    }

    public function render()
    {
        return view('livewire.hre.selected-employees');
    }

    public function generatePDF()
    {

        $timeStart = [];
        $timeEnd = [];
        $totalOT = [];

        foreach ($this->selectedEmployees as $empId) {
            $timeStart[$empId] = $this->employeeTimeData[$empId]['TimeStart'];
            $timeEnd[$empId] = $this->employeeTimeData[$empId]['TimeEnd'];
            $totalOT[$empId] = $this->employeeTimeData[$empId]['TotalOT'];
        }
        // ส่งข้อมูลทั้งหมดไปยัง confirmedSave
        $this->dispatch('confirmedGeneratePDF', [
            'selectedEmployees' => $this->selectedEmployees,
            'OTDate' => $this->OTDate,
            'TypeOTID' => $this->TypeOTID,
            'TimeStart' => $timeStart,
            'TimeEnd' => $timeEnd,
            'TotalOT' => $totalOT,
        ]);
    }
}
