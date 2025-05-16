<?php

namespace App\Livewire\HRE;

use App\Models\User;
use Livewire\Component;
use App\Models\HRE\Attendance;
use ZKLib;


class AttendanceTable extends Component
{
    public $attendances = [];
    public function mount()
    {
        $this->loadAttendances();
    }

    public function loadAttendances()
    {
        $this->attendances = Attendance::with('user')->latest()->limit(20)->get();
    }
    public function render()
    {
        return view('livewire.hre.attendance-table');
    }
}
