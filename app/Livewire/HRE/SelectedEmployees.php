<?php

namespace App\Livewire\HRE;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\HRE\Employee;
use App\Models\HRE\Overtime;

class SelectedEmployees extends Component
{
    public $selectedEmployees = [];
    public $employees = [];
    public $TimeStart = [];
    public $TimeEnd = [];
    public $OTDate;
    public $TotalOT;
    public $TypeOTID = 1000;


    protected $listeners = [
        'employeesSelected' => 'updateSelectedEmployees',
        'generatePDF' => 'generatePDF',
    ];

    public function mount()
    {
        $this->employees = collect(); // เริ่มต้นด้วย Collection ว่าง
        foreach ($this->selectedEmployees as $empId) {
            if (!isset($this->TimeStart[$empId])) {
                $this->TimeStart[$empId] = '';
            }
            if (!isset($this->TimeEnd[$empId])) {
                $this->TimeEnd[$empId] = '';
            }
            if (!isset($this->TotalOT[$empId])) {
                $this->TotalOT[$empId] = '';
            }
        }
    }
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

            $totalOT = round($startTime->diffInMinutes($endTime) / 60, 2);

            // อัพเดตในตัวแปรที่ใช้ bind input
            $this->TotalOT[$empId] = $totalOT;

            return $returnValue ? $totalOT : null;
        } catch (\Exception $e) {
            return 0;
        }
    }



    public function updateSelectedEmployees($selectedEmployees)
    {
        // หาพนักงานที่ถูกลบออกไป
        $removedEmployees = array_diff($this->selectedEmployees, $selectedEmployees);

        // อัพเดต selectedEmployees ก่อน
        $this->selectedEmployees = $selectedEmployees;

        // อัพเดต employees
        $this->employees = Employee::whereIn('EmpID', $this->selectedEmployees)->get();

        // ลบข้อมูลเวลาของพนักงานที่ถูกลบออก
        foreach ($removedEmployees as $empId) {
            unset($this->TimeStart[$empId], $this->TimeEnd[$empId], $this->TotalOT[$empId]);
        }

        // ตรวจสอบพนักงานใหม่ที่ถูกเพิ่มเข้ามา และเซ็ตค่า default
        foreach ($this->selectedEmployees as $empId) {
            if (!isset($this->TimeStart[$empId])) {
                $this->TimeStart[$empId] = '';
            }
            if (!isset($this->TimeEnd[$empId])) {
                $this->TimeEnd[$empId] = '';
            }
            if (!isset($this->TotalOT[$empId])) {
                $this->TotalOT[$empId] = '';
            }
        }
    }


    public function removeEmployee($employeeId)
    {
        $this->selectedEmployees = array_values(array_diff($this->selectedEmployees, [$employeeId]));
        // ลบข้อมูลเวลาที่เกี่ยวข้อง
        unset($this->TimeStart[$employeeId]);
        unset($this->TimeEnd[$employeeId]);

        // อัพเดทรายชื่อพนักงานที่แสดงผล
        $this->employees = Employee::whereIn('EmpID', $this->selectedEmployees)->get();
        $this->dispatch('employeeRemoved', $employeeId);
    }



    public function saveOvertime()
    {
        // ตรวจสอบข้อมูลพื้นฐาน
        if (empty($this->OTDate)) {
            session()->flash('error', 'กรุณาเลือกวันที่ทำโอที');
            return;
        }

        if (empty($this->TypeOTID)) {
            session()->flash('error', 'กรุณาเลือกประเภทโอที');
            return;
        }

        // ตรวจสอบว่ามีพนักงานถูกเลือก
        if (count($this->selectedEmployees) === 0) {
            session()->flash('error', 'กรุณาเลือกพนักงานอย่างน้อย 1 คน');
            return;
        }

        // ตรวจสอบข้อมูลเวลาของแต่ละพนักงาน
        foreach ($this->selectedEmployees as $empId) {
            if (empty($this->TimeStart[$empId])) {
                session()->flash('error', "กรุณากรอกเวลาเริ่มงานสำหรับพนักงาน ID: $empId");
                return;
            }
            if (empty($this->TimeEnd[$empId])) {
                session()->flash('error', "กรุณากรอกเวลาเลิกงานสำหรับพนักงาน ID: $empId");
                return;
            }
            if (empty($this->TotalOT[$empId])) {
                session()->flash('error', "กรุณากรอกเวลาเลิกงานสำหรับพนักงาน ID: $empId");
                return;
            }
        }


        // ส่งข้อมูลทั้งหมดไปยัง confirmedSave
        $this->dispatch('confirmedSave', [
            'selectedEmployees' => $this->selectedEmployees,
            'OTDate' => $this->OTDate,
            'TypeOTID' => $this->TypeOTID,
            'TimeStart' => $this->TimeStart,
            'TimeEnd' => $this->TimeEnd,
            'TotalOTs' => $this->TotalOT,
        ]);
    }

    public function render()
    {
        return view('livewire.hre.selected-employees', []);
    }

    public function generatePDF()
    {
        // ตรวจสอบข้อมูลพื้นฐาน
        if (empty($this->OTDate)) {
            session()->flash('error', 'กรุณาเลือกวันที่ทำโอที');
            return;
        }

        if (empty($this->TypeOTID)) {
            session()->flash('error', 'กรุณาเลือกประเภทโอที');
            return;
        }

        // ตรวจสอบว่ามีพนักงานถูกเลือก
        if (count($this->selectedEmployees) === 0) {
            session()->flash('error', 'กรุณาเลือกพนักงานอย่างน้อย 1 คน');
            return;
        }

        // ตรวจสอบข้อมูลเวลาของแต่ละพนักงาน
        foreach ($this->selectedEmployees as $empId) {
            if (empty($this->TimeStart[$empId])) {
                session()->flash('error', "กรุณากรอกเวลาเริ่มงานสำหรับพนักงาน ID: $empId");
                return;
            }
            if (empty($this->TimeEnd[$empId])) {
                session()->flash('error', "กรุณากรอกเวลาเลิกงานสำหรับพนักงาน ID: $empId");
                return;
            }
            if (empty($this->TotalOT[$empId])) {
                session()->flash('error', "กรุณากรอกเวลาเลิกงานสำหรับพนักงาน ID: $empId");
                return;
            }
        }


        // ส่งข้อมูลทั้งหมดไปยัง confirmedSave
        $this->dispatch('confirmedGeneratePDF', [
            'selectedEmployees' => $this->selectedEmployees,
            'OTDate' => $this->OTDate,
            'TypeOTID' => $this->TypeOTID,
            'TimeStart' => $this->TimeStart,
            'TimeEnd' => $this->TimeEnd,
            'TotalOTs' => $this->TotalOT,
        ]);
    }
}
