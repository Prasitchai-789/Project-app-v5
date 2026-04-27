<?php

namespace App\Livewire\HRE;

use App\Models\HRE\LeaveRequest;
use Carbon\Carbon;
use Livewire\Component;
use App\Models\HRE\Employee;

class EmployeeViewLive extends Component
{
    protected $paginationTheme = 'tailwind';
    protected $listeners = ['deleteConfirmed' => 'deleteItem'];
    public $edit = false;
    public $showModalRepair = false;
    public $deleteId;
    public $updateId;
    public Employee $employee;
    public $employeeViewId;
    public $EmpID;
    public $viewEmployee_id = "";
    public $IDCardNumber;
    public $EmpCode;
    public $EmpTitle;
    public $sex;
    public $EmpName;
    public $Position;
    public $DeptID;
    public $DeptName;
    public $BeginWorkDate;
    public $BirthDay;
    public $EduID;
    public $EduName;
    public $ReligionID;
    public $ReligionName;
    public $Address;
    public $SubDistID;
    public $SubDistName;
    public $DistID;
    public $DistrictID = "";
    public $DistName;
    public $ProvinceName;
    public $ZipCode;
    public $Image;
    public $Status = "";
    public $Email;
    public $Title;
    public $age;
    public $Yearofservice;
    public $CodeDistricts;
    public $CodeSubDistricts;
    public $FilterEmp;
    public $Company;
    public $FilterCompany;
    public $FilterStatus;
    public $Tel;
    public $provinceID;
    public $districtID;

    public function mount()
    {
        $this->employeeViewId = (int) session('employeeViewId');
    }

    public function render()
    {
        $this->employee = Employee::where('EmpID', $this->employeeViewId)->first();
        $year = now()->year;



        return view(
            'livewire.hre.employee-view-live',
            [
                'employee' => $this->employee,
            ]
        );
    }
}
