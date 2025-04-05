<?php

namespace App\Livewire\HRE;

use Livewire\Component;
use App\Models\HRE\LeaveRequest;

class LeaveRequestLive extends Component
{
    public $leave_type = '';
    public $start_date;
    public $end_date;
    public $days = 0;
    public $reason = '';

    public function updatedStartDate($value)
    {
        if ($this->start_date && $this->end_date) {
            $this->calculateDays();
        }
    }

    public function updatedEndDate($value)
    {
        if ($this->start_date && $this->end_date) {
            $this->calculateDays();
        }
    }

    public function calculateDays()
    {
        $start = \Carbon\Carbon::parse($this->start_date);
        $end = \Carbon\Carbon::parse($this->end_date);
        $this->days = $start->diffInDays($end) + 1;
    }
    public function submit()
    {
        $this->validate();

        $request = LeaveRequest::create([
            // 'employee_id' => auth()->user()->employee->id,
            'leave_type' => $this->leave_type,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'days' => $this->days,
            'reason' => $this->reason,
            'status' => 'pending',
        ]);

        session()->flash('message', 'ส่งคำขอลางานเรียบร้อยแล้ว');
        $this->reset();
    }
    public function render()
    {
        return view('livewire.hre.leave-request-live');
    }
}
