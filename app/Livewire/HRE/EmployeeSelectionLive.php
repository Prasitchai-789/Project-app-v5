<?php

namespace App\Livewire\HRE;

use Livewire\Component;
use App\Models\WIN\EMDept;
use App\Models\HRE\Employee;
use Livewire\WithPagination;
use App\Models\WIN\WebappDept;

class EmployeeSelectionLive extends Component
{
    use WithPagination;
    public $selectedDepartment;
    public $employees = [];
    public $selectedEmployees = [];
    public $TimeEnd = [];
    public $TimeStart = [];

    protected $listeners = ['employeeRemoved' => 'employeeRemoved'];

    public function fetchEmployees()
    {
        $this->employees = Employee::where('DeptID', $this->selectedDepartment)
            ->where('Company', 'ISP')
            ->where('Status', 1)->get();
    }


    public function toggleEmployee($employeeId)
    {
        if (in_array($employeeId, $this->selectedEmployees)) {
            $this->selectedEmployees = array_values(array_diff($this->selectedEmployees, [$employeeId]));
            unset($this->TimeStart[$employeeId]);
            unset($this->TimeEnd[$employeeId]);
        } else {
            $this->selectedEmployees[] = $employeeId;
        }
        
        $this->dispatch('employeesSelected', $this->selectedEmployees);

    }

    public function employeeRemoved($employeeId)
    {
       //
    }
    public function render()
    {
        $departments = WebappDept::all();
        return view('livewire.hre.employee-selection-live', [
            'departments' => $departments
        ]);
    }
}
