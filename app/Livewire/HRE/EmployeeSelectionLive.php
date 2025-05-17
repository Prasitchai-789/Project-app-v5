<?php

namespace App\Livewire\HRE;

use Livewire\Component;
use App\Models\WIN\EMDept;
use App\Models\HRE\Employee;
use Livewire\WithPagination;
use App\Models\WIN\WebappDept;
use Illuminate\Container\Attributes\Log;

class EmployeeSelectionLive extends Component
{
    use WithPagination;
    public $selectedDepartment;
    public $employees;
    public $selectedEmployees = [];

    protected $listeners = ['clearSelectedEmployees' => 'clearSelection'];

    public function mount()
    {
        $this->employees = collect();
    }

    public function updatedSelectedDepartment($value)
    {
        $this->fetchEmployees();
        $this->selectedEmployees = [];
        $this->dispatch('employeesSelected', $this->selectedEmployees);
    }

    public function fetchEmployees()
    {
        if ($this->selectedDepartment) {
            $this->employees = Employee::where('DeptID', $this->selectedDepartment)
                ->where('Status', 1)
                ->get();
        } else {
            $this->employees = collect();
        }
    }

    public function syncSelectedEmployees()
    {
        $this->dispatch('employeesSelected', $this->selectedEmployees);
    }

    public function clearSelection()
    {
        $this->selectedEmployees = [];
        $this->dispatch('employeesSelected', $this->selectedEmployees);
    }
    public function render()
    {
        $departments = WebappDept::all();
        return view('livewire.hre.employee-selection-live', [
            'departments' => $departments
        ]);
    }
}
