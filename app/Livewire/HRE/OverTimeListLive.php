<?php

namespace App\Livewire\HRE;

use Carbon\Carbon;
use Livewire\Component;
use Carbon\CarbonPeriod;
use App\Models\HRE\Employee;
use App\Models\HRE\Overtime;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\WIN\WebappDept;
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
    public $DeptSelect = 'all';
    public $isLoading = false;
    public $loadingMessage;

    // public function initLoading()
    // {
    //     $this->isLoading = true;
    // }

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
    public function changeCompany()
    {

        $this->resetPage();
        // $this->isLoading = false;
    }
    public function render()
    {
        try {
            $this->isLoading = true;
            $this->loadingMessage = 'กำลังโหลดข้อมูลพนักงาน...';

            Carbon::setLocale('th');

            // สร้าง query พื้นฐาน
            $query = Employee::query()
                ->with(['empTitle', 'webDept', 'education'])
                ->when($this->CompanySelect, fn($q) => $q->where('Company', $this->CompanySelect))
                ->when($this->DeptSelect && $this->DeptSelect !== 'all', fn($q) => $q->where('DeptID', $this->DeptSelect))
                ->when($this->activeTab === 'working', fn($q) => $q->where('Status', 1))
                ->when($this->activeTab === 'resigned', fn($q) => $q->where('Status', 0))
                ->when($this->search, fn($q) => $q->where(function ($q) {
                    $q->where('EmpName', 'like', '%' . $this->search . '%')
                        ->orWhere('EmpCode', 'like', '%' . $this->search . '%')
                        ->orWhere('Position', 'like', '%' . $this->search . '%')
                        ->orWhere('IDCardNumber', 'like', '%' . $this->search . '%');
                }))
                ->orderBy($this->sortField, $this->sortDirection);

            // คำนวณวันที่
            $year = now()->year;
            $month = now()->month;
            $startDate = Carbon::createFromDate($year, $month - 1, 21);
            $endDate = Carbon::createFromDate($year, $month, 20);
            $dates = collect(CarbonPeriod::create($startDate, $endDate))
                ->map(fn($date) => $date->format('Y-m-d'));

            // ดึงข้อมูล paginate
            $employees = $query->paginate($this->perPage);

            // Transform ข้อมูล
            $employees->getCollection()->transform(function ($employee) use ($dates) {
                $employee->ot_summary = $dates->mapWithKeys(function ($date) use ($employee) {
                    $ot = Overtime::where('EmpID', $employee->EmpID)
                        ->whereDate('OTDate', $date)
                        ->first();

                    return [$date => $ot ? $ot->TotalOT : null];
                });
                return $employee;
            });

            // นับจำนวนพนักงาน
            $workingCount = Employee::where('Status', 1)
                ->when($this->CompanySelect, fn($q) => $q->where('Company', $this->CompanySelect))
                ->count();

            $resignedCount = Employee::where('Status', 0)
                ->when($this->CompanySelect, fn($q) => $q->where('Company', $this->CompanySelect))
                ->count();

            $totalCount = Employee::count();
            $depts = WebappDept::orderBy('DeptID')->get();

            return view('livewire.hre.over-time-list-live', [
                'employees' => $employees,
                'workingCount' => $workingCount,
                'resignedCount' => $resignedCount,
                'totalCount' => $totalCount,
                'dates' => $dates,
                'depts' => $depts
            ]);
        } catch (\Exception $e) {
            $this->isLoading = false;
            $this->dispatchBrowserEvent('error', [
                'message' => 'เกิดข้อผิดพลาดในการโหลดข้อมูล: ' . $e->getMessage()
            ]);
            return view('livewire.hre.over-time-list-live', [
                'employees' => collect([]),
                'workingCount' => 0,
                'resignedCount' => 0,
                'totalCount' => 0,
                'dates' => collect([]),
                'depts' => collect([])
            ]);
        } finally {
            $this->isLoading = false;
        }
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
