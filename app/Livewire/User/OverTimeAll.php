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
use Rap2hpoutre\FastExcel\FastExcel;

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
    public $loadingMessage = '';
    public $DayOff = 0;
    public $isLoading = false;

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
    public $month;
    public $monthFilter = '';
    public Employee $employee;
    public function mount()
    {
        $this->activeTab = 'working';
        $this->CompanySelect = session('CompanySelect', 'ISP');
        $now = now();

        if ($now->day > 21) {
            $nextMonth = $now->copy()->addMonth();
            $this->monthFilter = $nextMonth->month;
        } else {
            $this->monthFilter = $now->month;
        }
    }

    public function changeMonth()
    {
        //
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

        if (Auth::user()->hasAnyRole(['developer', 'admin-HRE'])) {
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
        $month = $this->monthFilter;
        // กำหนดช่วงวันที่
        $startDate = Carbon::createFromDate($year, $month - 1, 21); // 21 มี.ค.
        $endDate = Carbon::createFromDate($year, $month, 20);
        $daysInMonth = Carbon::createFromDate($year, $month)->daysInMonth;

        Carbon::setLocale('th');

        $dates = collect(CarbonPeriod::create($startDate, $endDate))->map(function ($date) {
            return $date->format('Y-m-d'); // เก็บเฉพาะวันที่
        });


        $employees = $query->paginate($this->perPage);
        $workingCount = Employee::where('Status', 1)->where('Company', $this->CompanySelect)->count();
        $resignedCount = Employee::where('Status', 0)->where('Company', $this->CompanySelect)->count();
        $totalCount = Employee::count();

        $employees->getCollection()->transform(function ($employee) use ($dates) {
            $employee->ot_summary = $dates->mapWithKeys(function ($date) use ($employee) {
                // รวม OT ทั้งหมดของพนักงานในวันนั้น
                $totalOT = Overtime::where('EmpID', $employee->EmpID)
                    ->whereDate('OTDate', $date)
                    ->sum('TotalOT');

                return [
                    $date => $totalOT > 0 ? $totalOT : null, // หรือใส่ '-' ถ้าไม่มี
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

    public function exportOvertimeExcel()
    {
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

        if (Auth::user()->hasAnyRole(['developer', 'admin-HRE'])) {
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

        $employees = $query->get();
        $year = now()->year;
        $month = $this->monthFilter;
        $startDate = Carbon::createFromDate($year, $month - 1, 21);
        $endDate = Carbon::createFromDate($year, $month, 20);

        $dates = collect(CarbonPeriod::create($startDate, $endDate))->map(function ($date) {
            return $date->format('Y-m-d');
        });

        $data = $employees->map(function ($employee) use ($dates) {
            $row = [
                'รหัสพนักงาน' => $employee->EmpCode,
                'ชื่อ' => $employee->empTitle->EmpTitleName . $employee->EmpName,
                'ฝ่าย' => $employee->webDept->DeptName ?? '-',
            ];

            foreach ($dates as $date) {
                // รวม OT ของวันนั้นทั้งหมด
                $totalOT = Overtime::where('EmpID', $employee->EmpID)
                    ->whereDate('OTDate', $date)
                    ->sum('TotalOT');

                    $row[$date] = $totalOT > 0 ? number_format($totalOT, 1) : '-';
            }

            return $row;
        });

        return response()->streamDownload(function () use ($data) {
            (new FastExcel($data))->export('php://output');
        }, 'overtime-summary-' . now()->format('Y-m-d') . '.xlsx');
    }
}
