<?php

namespace App\Livewire\HRE;

use Carbon\Carbon;
use Livewire\Component;
use Carbon\CarbonPeriod;
use App\Models\HRE\Employee;
use App\Models\HRE\Overtime;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\HRE\LeaveRequest;

class OverTimeListLive extends Component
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



        $year = now()->year;
        $month = now()->month;
        // กำหนดช่วงวันที่
        $startDate = Carbon::createFromDate($year, $month - 1, 21); // 21 มี.ค.
        $endDate = Carbon::createFromDate($year, $month, 20);
        $daysInMonth = Carbon::createFromDate($year, $month)->daysInMonth;

        $dates = collect(CarbonPeriod::create($startDate, $endDate))->map(function ($date) {
            return $date->format('Y-m-d');
        });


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
        return view('livewire.hre.over-time-list-live', [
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
