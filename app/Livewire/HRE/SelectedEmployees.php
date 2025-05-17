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



    public function updateSelectedEmployees($selectedEmployees)
    {
        // เก็บค่าเดิมไว้
        $oldTimeStart = $this->TimeStart;
        $oldTimeEnd = $this->TimeEnd;
        $oldTotalOT = $this->TotalOT;

        // หาพนักงานที่ถูกลบออกไป
        $removedEmployees = array_diff($this->selectedEmployees, $selectedEmployees);

        // ลบข้อมูลเวลาของพนักงานที่ถูกลบออก
        foreach ($removedEmployees as $empId) {
            unset($oldTimeStart[$empId], $oldTimeEnd[$empId], $oldTotalOT[$empId]);
        }

        // อัพเดต selectedEmployees
        $this->selectedEmployees = $selectedEmployees;

        // อัพเดต employees
        $this->employees = Employee::whereIn('EmpID', $this->selectedEmployees)->get();

        // เก็บข้อมูลเวลาที่เหลืออยู่ (ของพนักงานที่ยังเลือก)
        $this->TimeStart = [];
        $this->TimeEnd = [];
        $this->TotalOT = [];

        foreach ($this->selectedEmployees as $empId) {
            $this->TimeStart[$empId] = $oldTimeStart[$empId] ?? '';
            $this->TimeEnd[$empId] = $oldTimeEnd[$empId] ?? '';
            $this->TotalOT[$empId] = $oldTotalOT[$empId] ?? '';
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
