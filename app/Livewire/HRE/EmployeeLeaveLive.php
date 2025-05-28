<?php

namespace App\Livewire\HRE;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\HRE\Employee;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\WIN\WebappDept;
use App\Models\HRE\LeaveRequest;

class EmployeeLeaveLive extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $perPage = 10;
    public $search = '';
    public $sortField = 'EmpID';
    public $sortDirection = 'asc';
    public $currentStep = 1;
    public $activeTab = 'working';
    public $CompanySelect = '';
     public $DeptSelect = 'all';
    public $EmpID = '';

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }
    protected $paginationTheme = 'tailwind';
    protected $listeners = ['deleteConfirmed' => 'deleteItem'];
    public $edit = false;
    public $showModal = false;
    public Employee $employee;
    public function mount()
    {
        $this->activeTab = 'working'; // ตั้งค่าเริ่มต้นให้แสดงแท็บ "working"
        $this->CompanySelect = session('CompanySelect', 'ISP'); // กำหนดค่าเริ่มต้นให้กับ CompanySelect
    }
    public function changeDept()
    {
        $this->resetPage();
    }
    public function render()
    {
        Carbon::setLocale('th');

        $query = Employee::query()
            ->with(['empTitle', 'webDept', 'education'])
            ->when($this->CompanySelect, function ($query) {
                return $query->where('Company', $this->CompanySelect);
            })
            ->when($this->DeptSelect && $this->DeptSelect !== 'all', fn($q) => $q->where('DeptID', $this->DeptSelect))
            ->when($this->activeTab === 'working', function ($query) {
                return $query->where('Status', 1);
            })
            ->when($this->activeTab === 'resigned', function ($query) {
                return $query->where('Status', 0);
            })
            ->when($this->search, function ($query) {
                return $query->where(function ($q) {
                    $q->where('EmpName', 'like', '%' . $this->search . '%')
                        ->orWhere('EmpCode', 'like', '%' . $this->search . '%')
                        ->orWhere('Position', 'like', '%' . $this->search . '%')
                        ->orWhere('IDCardNumber', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy($this->sortField, $this->sortDirection);


        $year = now()->year;


        $employees = $query->paginate($this->perPage);
        $workingCount = Employee::where('Status', 1)->where('Company', $this->CompanySelect)->count();
        $resignedCount = Employee::where('Status', 0)->where('Company', $this->CompanySelect)->count();
        $totalCount = Employee::count();

        $employees->getCollection()->transform(function ($employee) use ($year) {
            $employee->leave_summary = $this->getLeaveSummary($employee->EmpID, $year);
            return $employee;
        });

        $depts = WebappDept::orderBy('DeptID')->get();

        return view('livewire.hre.employee-leave-live', [
            'employees' => $employees,
            'workingCount' => $workingCount,
            'resignedCount' => $resignedCount,
            'totalCount' => $totalCount,
            'depts' => $depts,
            'leaveTypes' => [
                1009 => 'กิจส่วนตัว',
                1008 => 'พักร้อน',
                1004 => 'ป่วย',
                1005 => 'คลอดบุตร',
                1001 => 'อุปสมบท',
            ]

        ]);
    }

    private function getLeaveSummary($empId, $year)
    {
        return LeaveRequest::where('EmpID', $empId)
            ->whereYear('DateStart', $year)
            ->whereIn('DocStatus', [1001])
            ->selectRaw('TypeDayOffID, SUM(TotalLeave) as total')
            ->groupBy('TypeDayOffID')
            ->get()
            ->pluck('total', 'TypeDayOffID');
    }
}
