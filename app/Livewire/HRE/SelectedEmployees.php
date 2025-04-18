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
    }




    // public function updateSelectedEmployees($selectedEmployees)
    // {
    //     $this->selectedEmployees = $selectedEmployees;
    //     $this->employees = Employee::whereIn('EmpID', $this->selectedEmployees)->get();

    //     // ตั้งค่าเริ่มต้นให้ TimeStart และ TimeEnd สำหรับพนักงานที่เพิ่งถูกเลือก
    //     foreach ($this->selectedEmployees as $empId) {
    //         if (!isset($this->TimeStart[$empId])) {
    //             $this->TimeStart[$empId] = ''; // หรือค่าเริ่มต้นที่คุณต้องการ
    //         }
    //         if (!isset($this->TimeEnd[$empId])) {
    //             $this->TimeEnd[$empId] = ''; // หรือค่าเริ่มต้นที่คุณต้องการ
    //         }
    //     }
    // }

    public function updateSelectedEmployees($selectedEmployees)
    {
        // เก็บค่าเดิมของ TimeStart และ TimeEnd ก่อน
        $oldTimeStart = $this->TimeStart;
        $oldTimeEnd = $this->TimeEnd;
        $oldTotalOT = $this->TotalOT;

        // รีเซ็ตเฉพาะ arrays ที่เกี่ยวข้องกับพนักงาน
        $this->TimeStart = [];
        $this->TimeEnd = [];
        $this->TotalOT = [];
        $this->selectedEmployees = $selectedEmployees;

        // ดึงข้อมูลพนักงานที่เลือก (เฉพาะคนที่ยังไม่เคยดึง)
        $newEmployees = Employee::whereIn('EmpID', $this->selectedEmployees)
            ->whereNotIn('EmpID', array_keys($oldTimeStart))
            ->get();

        // รวมพนักงานทั้งหมด
        $this->employees = Employee::whereIn('EmpID', $this->selectedEmployees)->get();

        // ตั้งค่าเริ่มต้น โดยคงค่าที่กรอกไว้แล้วถ้ามี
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
