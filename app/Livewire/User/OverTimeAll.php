<?php

namespace App\Livewire\User;

use Carbon\Carbon;
use Livewire\Component;
use Carbon\CarbonPeriod;
use App\Models\HRE\Employee;
use App\Models\HRE\Overtime;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\HRE\LeaveRequest;
use Illuminate\Support\Facades\Auth;

class OverTimeAll extends Component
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
    public $EmpID = '';
    public $DeptID = '';
    public $DayOff = 0;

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
    public function render()
    {
        Carbon::setLocale('th');

        $employeeUser = Auth::user();
        if ($employeeUser) {
            $employeeId = $employeeUser->emp_id;
        } else {
            $employeeId = null;
        }
        $employees = Employee::where('EmpID', $employeeId)
            ->first();
        if ($employees) {
            $this->EmpID = $employees->EmpID;
            $this->DeptID = $employees->DeptID;
        } else {
            $this->EmpID = null;
        }

        if (Auth::user()->hasAnyRole(['developer'])) {
            $query = Employee::query()
                ->with(['empTitle', 'webDept', 'education'])
                ->when($this->CompanySelect, function ($query) {
                    return $query->where('Company', $this->CompanySelect);
                })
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
        } elseif (Auth::user()->hasAnyRole(['admin', 'GM', 'admin-HRE', 'admin-ACC', 'admin-QMR', 'admin-PRO', 'admin-RPO', 'admin-MAR', 'admin-QAC', 'admin-SEC', 'admin-PUR', 'admin-MT'])) {
            $query = Employee::query()
                ->with(['empTitle', 'webDept', 'education'])
                ->where('DeptID', $this->DeptID)
                ->when($this->CompanySelect, function ($query) {
                    return $query->where('Company', $this->CompanySelect);
                })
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
        } else {
            $query = Employee::query()
                ->with(['empTitle', 'webDept', 'education'])
                ->where('EmpID', $this->EmpID)
                ->when($this->CompanySelect, function ($query) {
                    return $query->where('Company', $this->CompanySelect);
                })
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
        }


        $year = now()->year;
        $month = now()->month;
        // กำหนดช่วงวันที่
        $startDate = Carbon::createFromDate($year, $month - 1, 21); // 21 มี.ค.
        $endDate = Carbon::createFromDate($year, $month, 20);
        $daysInMonth = Carbon::createFromDate($year, $month)->daysInMonth;

        Carbon::setLocale('th'); // ตั้ง locale เป็นภาษาไทย

        // $dates = collect(CarbonPeriod::create($startDate, $endDate))->map(function ($date) {
        //     return $date->translatedFormat('Y-m-d (D)'); // D = ชื่อวันแบบย่อ เช่น จ., อ.
        // });
        $dates = collect(CarbonPeriod::create($startDate, $endDate))->map(function ($date) {
            return $date->format('Y-m-d'); // เก็บเฉพาะวันที่
        });


        // $dates = collect(CarbonPeriod::create($startDate, $endDate))->map(function ($date) {
        //     return $date->format('Y-m-d');
        // });


        $employees = $query->paginate($this->perPage);
        $workingCount = Employee::where('Status', 1)->where('Company', $this->CompanySelect)->count();
        $resignedCount = Employee::where('Status', 0)->where('Company', $this->CompanySelect)->count();
        $totalCount = Employee::count();

        $employees->getCollection()->transform(function ($employee) use ($dates) {
            $employee->ot_summary = $dates->mapWithKeys(function ($date) use ($employee) {
                // ดึงข้อมูล OT ของพนักงานคนนี้ในวันนั้น
                $ot = Overtime::where('EmpID', $employee->EmpID)
                    ->whereDate('OTDate', $date)
                    ->first();

                return [
                    $date => $ot ? $ot->TotalOT : null, // หรือแสดง '-' ก็ได้
                ];
            });

            return $employee;
        });

        return view('livewire.user.over-time-all', [
            'employees' => $employees,
            'workingCount' => $workingCount,
            'resignedCount' => $resignedCount,
            'totalCount' => $totalCount,
            'dates' => $dates,


        ]);
    }
    private function getOvertimeSummary($empId, $year)
    {
        return LeaveRequest::where('EmpID', $empId)
            ->whereYear('DateStart', $year)
            ->selectRaw('TypeDayOffID, SUM(TotalLeave) as total')
            ->groupBy('TypeDayOffID')
            ->get()
            ->pluck('total', 'TypeDayOffID');
    }
}
