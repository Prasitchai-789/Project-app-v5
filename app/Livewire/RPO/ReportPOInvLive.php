<?php

namespace App\Livewire\RPO;

use DateTime;
use Carbon\Carbon;
use Livewire\Component;
use App\Models\WIN\POInvHD;
use App\Models\RPO\PalmPlan;
use App\Models\WIN\EMVendor;
use Livewire\WithPagination;
use App\Models\WIN\POInvDTCar;
use App\Models\WIN\WebappPOInv;
use App\Models\RPO\SetPriceScaler;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Services\PalmPurchaseReportService;

class ReportPOInvLive extends Component
{
    use WithPagination;
    protected $paginationTheme = 'tailwind';
    protected $listeners = [
        'deleteConfirmed' => 'deleteItem',
        'refreshComponent' => 'render',
        'openModalSet' => 'openModalSet',
    ];
    public $edit = false;
    public WebappPOInv $webappPOInv;
    public SetPriceScaler $setPriceScaler;
    public $showModal = false;
    public $showModalSet = false;
    public $showModalTableSet = false;
    public $deleteId;
    public $updateId;

    public
        $POInvID,
        $DocuDate,
        $BillID,
        $VendorCarID,
        $TypeCarID,
        $GoodIB,
        $GoodOB,
        $GoodNet,
        $Price1,
        $Amnt1,
        $Price2,
        $Amnt2,
        $VendorCode,
        $VendorName,
        $StatusBill,
        $Grade,
        $Impurity,
        $Scaler,
        $DocuType;
    public $vendors;
    public $set_price;
    public $set_scaler;
    public $selectedDate;
    public $totalPalmOfDate;
    public $totalPalmOfAmnt2;
    public $totalAmnt2OfDate;
    public $totalItemOfDate;
    public $sumRamOfDate;
    public $sumAgrOfDate;
    public $AvgPrice;
    public $countRamOfDate;
    public $totalPalmOfMonth;
    public $totalAmnt2OfMonth;
    public $avgPriceOfMonth;
    public $progressItem = 0;
    public $progressRam = 0;
    public $progressAgr = 0;
    public $progressFFB = 0;
    public $vendorCarID;
    public $sumVendor;
    public $avgPrice2;
    public $progressMaxPrice2;
    public $progressAvg;

    public $selectedMonth; // เดือนที่เลือก
    public $selectedYear; // เดือนที่เลือก
    public $monthNumber; // ตัวเลขเดือน
    public $categoriesGD = []; // ข้อมูลวัน
    public $dataSeriesGD = []; // ข้อมูลผลรวม GoodNet

    public bool $isLoading = false;
    public  $loadingMessage;
    public  $DateStart;
    public  $DateEnd;
    public  $dailyStats;
    public $totalPalmOfYear;
    public $totalAmnt2OfYear;
    public $totalItemOfYear;
    public $totalPalmOfAmnt2Year;
    public $AvgPriceYear;
    public $chartData = [];


    public function initLoading()
    {
        $this->isLoading = true;
    }
    public function openModal()
    {
        $this->edit = false;
        $this->showModal = true;
    }
    public function closeModal()
    {
        $this->resetInputFields();
        $this->showModal = false;
    }

    public function resetInputFields()
    {
        //
    }


    public function mount()
    {
        $this->DocuDate = now()->subDays()->format('Y-m-d');
        $this->selectedDate = now()->subDays()->format('Y-m-d');
        $now = Carbon::now();
        $this->selectedYear = $now->year;   // ค่าเริ่มต้นเป็นปีปัจจุบัน
        $this->selectedMonth = $now->month;
        $this->setDate();
        $this->loadData();
    }

    public function setDate()
    {
        if (Carbon::parse($this->selectedDate)->greaterThan(Carbon::today())) {
            $this->selectedDate = Carbon::today()->toDateString(); // รีเซ็ตเป็นวันนี้
            $this->dispatch(
                'alertDate',
                position: "center",
                icon: "error",
                title: "ไม่พบข้อมูล",
                text: "ไม่สามารถเลือกวันที่มากกว่าวันปัจจุบันได้ !",
                showConfirmButton: false,
                timer: 2500
            );
        }
    }

     public function loadData()
    {
        $month = now()->month;
        $year = now()->year;

        $date = Carbon::createFromDate($year, $month, 1);

        $startDate = $date->startOfMonth()->format('Y-m-d');
        $endDate = $date->endOfMonth()->format('Y-m-d');
        $service = new PalmPurchaseReportService();
        $palmPurchaseDaily = $service->getDailyBreakdown($startDate, $endDate);

        $labels = [];
        $series = [];

        foreach ($palmPurchaseDaily as $data) {
            $parts = explode(' ', $data['period_label']);
            $labels[] = $parts[0]; // วันที่
            $series[] = $data['total_palm'] ?? 0; // ใช้ 0 ถ้าเป็น null
        }

        $this->chartData = [
            'labels' => $labels,
            'series' => $series
        ];

        $this->dispatch('chart-updated', $this->chartData);
    }
    public function render()
    {
        Carbon::setLocale('th');
        $latestDate = POInvHD::max('DocuDate'); //

        $year = Carbon::parse($this->selectedDate)->year;

        // สร้างช่วงวันที่ทั้งปี
        $startOfYear = Carbon::create($year, 1, 1)->startOfDay();
        $endOfYear = Carbon::create($year, 12, 31)->endOfDay();

        // Query ข้อมูลทั้งปี
        $webappPOInvYearQuery = WebappPOInv::whereBetween('DocuDate', [$startOfYear, $endOfYear]);

        // ผลรวมทั้งปี
        $this->totalPalmOfYear = $webappPOInvYearQuery->sum('GoodNet');
        $this->totalAmnt2OfYear = $webappPOInvYearQuery->sum('Amnt2') / 1000000;
        $this->totalItemOfYear = $webappPOInvYearQuery->count();
        $this->totalPalmOfAmnt2Year = (clone $webappPOInvYearQuery)->where('Amnt2', '!=', 0)->sum('GoodNet');

        // ใช้ค่าที่โหลดมาแล้ว เพื่อป้องกัน Query ซ้ำ
        if ($this->totalAmnt2OfYear > 0) {
            $this->AvgPriceYear = ($this->totalPalmOfYear > 0)
                ? (($this->totalAmnt2OfYear * 1000000) / $this->totalPalmOfAmnt2Year)
                : 0;
        } else {
            $this->AvgPriceYear = 0; // ป้องกันหารด้วยศูนย์
        }

        $this->selectedDate = $this->selectedDate ?? Carbon::today()->toDateString();
        $this->dailyStats = [];

        for ($i = 0; $i <= 6; $i++) {
            $date = Carbon::parse($this->selectedDate)->subDays($i)->format('Y-m-d');

            $poData = POInvHD::whereDate('DocuDate', $date)
                ->with([
                    'poDT' => fn($query) => $query->where('GoodID', 2156),
                    'vendor'
                ])
                ->orderBy('DocuDate', 'desc')
                ->get();

            $poDetails = $poData->flatMap(fn($item) => $item->poDT);

            // คำนวณค่ารวม
            $totalPalm = $poDetails->sum('GoodStockQty');
            $totalAmnt = $poDetails->sum('GoodAmnt') / 1000000;
            $avgPrice = ($totalPalm > 0) ? ($totalAmnt * 1000000 / $totalPalm) : 0;

            // คำนวณเฉพาะ VendorGroupID = 1001
            $sumRam = $poData
                ->filter(fn($item) => (string) $item->vendor?->VendorGroupID === '1001')
                ->flatMap(fn($item) => collect($item->poDT ?? []))
                ->sum('GoodStockQty');

            $this->dailyStats[] = [
                'date' => $date,
                'totalPalm' => $totalPalm,
                'totalAmnt' => $totalAmnt,
                'avgPrice' => $avgPrice,
                'sumRam' => $sumRam,
            ];
        }

        $sumVendors = WebappPOInv::selectRaw('VendorCode, SUM(GoodNet) as totalGoodNet, AVG(Price2) as avgPrice')
            ->whereBetween('DocuDate', [$startOfYear, $endOfYear])
            ->groupBy('VendorCode')
            ->orderByDesc('totalGoodNet') // เรียงจาก GoodNet มากไปน้อย
            ->limit(10)
            ->get();
        //----------------------

        // คำนวณค่าที่ต้องการ
        $this->totalPalmOfDate = $this->dailyStats[0]['totalPalm'];
        $this->totalAmnt2OfDate = $this->dailyStats[0]['totalAmnt'];

        // คำนวณเฉพาะข้อมูลที่ VendorGroupID = 1001
        $this->sumRamOfDate = $this->dailyStats[0]['sumRam'];


        // คำนวณราคาเฉลี่ย
        $this->AvgPrice = ($this->totalPalmOfDate > 0)
            ? (($this->totalAmnt2OfDate * 1000000) / $this->totalPalmOfDate)
            : 0;

        // คำนวณ totalPalmOfDate และ totalAmnt2OfDate คำนวณค่าเฉลี่ย
        $totalPalmOfDate = $this->dailyStats[0]['totalPalm'];
        $totalAmnt2OfDate = $this->dailyStats[0]['totalAmnt'];
        $avgPrice = $this->dailyStats[0]['avgPrice'];

        $totalPalmOfDate1 = $this->dailyStats[1]['totalPalm'];
        $totalAmnt2OfDate1 = $this->dailyStats[1]['totalAmnt'];
        $avgPrice1 = $this->dailyStats[1]['avgPrice'];

        $totalPalmOfDate2 = $this->dailyStats[2]['totalPalm'];
        $totalAmnt2OfDate2 = $this->dailyStats[2]['totalAmnt'];
        $avgPrice2 = $this->dailyStats[2]['avgPrice'];

        $totalPalmOfDate3 = $this->dailyStats[3]['totalPalm'];
        $totalAmnt2OfDate3 = $this->dailyStats[3]['totalAmnt'];
        $avgPrice3 = $this->dailyStats[3]['avgPrice'];

        $totalPalmOfDate4 = $this->dailyStats[4]['totalPalm'];
        $totalAmnt2OfDate4 = $this->dailyStats[4]['totalAmnt'];
        $avgPrice4 = $this->dailyStats[4]['avgPrice'];

        $totalPalmOfDate5 = $this->dailyStats[5]['totalPalm'];
        $totalAmnt2OfDate5 = $this->dailyStats[5]['totalAmnt'];
        $avgPrice5 = $this->dailyStats[5]['avgPrice'];

        $totalPalmOfDate6 = $this->dailyStats[6]['totalPalm'];
        $totalAmnt2OfDate6 = $this->dailyStats[6]['totalAmnt'];
        $avgPrice6 = $this->dailyStats[6]['avgPrice'];


        // คำนวณค่าเฉลี่ยย้อนหลัง 7 วัน

        $sortedStats = collect($this->dailyStats)->sortBy('date')->values();

        $dates = $sortedStats->pluck('date')->toArray();
        $avgPrices = $sortedStats->pluck('avgPrice')->toArray();

        $formattedDates = collect($dates)->map(function ($date) {
            return Carbon::parse($date)->format('d-m');
        });

        $selectedDate = Carbon::parse($this->selectedDate); // แปลง selectedDate เป็น Carbon
        $startOfMonth = $selectedDate->copy()->startOfMonth(); // วันที่ 1 ของเดือน
        $endOfSelectedDate = $selectedDate->copy(); // วันที่ selectedDate

        $poDataM = POInvHD::whereBetween('DocuDate', [$startOfMonth, $endOfSelectedDate])
            ->with(['poDT' => function ($query) {
                $query->where('GoodID', 2156); // กรองข้อมูลจาก poDT ที่มี GoodID = 2156
            }, 'vendor'])
            ->get();

        // รวมข้อมูล poDT
        $poDetailsM = $poDataM->flatMap(fn($item) => $item->poDT);

        // คำนวณผลรวมตั้งแต่ต้นเดือนถึง selectedDate
        $this->totalPalmOfMonth = $poDetailsM->sum('GoodStockQty');
        $this->totalAmnt2OfMonth = $poDetailsM->sum('GoodAmnt') / 1000000;

        // คำนวณค่าเฉลี่ย
        $this->avgPriceOfMonth = ($this->totalPalmOfMonth > 0)
            ? (($this->totalAmnt2OfMonth * 1000000) / $this->totalPalmOfMonth)
            : 0;

        // โหลดค่าแผนการผลิต
        $palmPlanData = PalmPlan::whereDate('created_at', $this->selectedDate)->first();
        $palmPlan = (int) ($palmPlanData->palm_plan ?? 0);
        $listPlan = (int) ($palmPlanData->list_plan ?? 0);

        // คำนวณผลลัพธ์
        $this->sumAgrOfDate = $this->totalPalmOfDate - $this->sumRamOfDate;
        $this->progressFFB = ($palmPlan > 0) ? ($this->totalPalmOfDate / $palmPlan) * 100 : 0;
        $this->progressRam = ($this->totalPalmOfDate > 0) ? ($this->sumRamOfDate / $this->totalPalmOfDate) * 100 : 0;
        $this->progressAgr = ($this->progressRam > 0) ? (100 - $this->progressRam) : 0;
        $this->progressItem = ($listPlan > 0) ? ($this->countRamOfDate / $listPlan) * 100 : 0;


        // โหลดค่าแผนการผลิต
        $palmPlanData = PalmPlan::whereDate('created_at', $this->selectedDate)->first();
        $palmPlan = (int) ($palmPlanData->palm_plan ?? 0);
        $listPlan = (int) ($palmPlanData->list_plan ?? 0);
        $maxPrice2 = WebappPOInv::max('Price2');
        $this->avgPrice2 = WebappPOInv::average('Price2');

        // คำนวณผลลัพธ์
        $this->sumAgrOfDate = $this->totalPalmOfDate - $this->sumRamOfDate;
        $this->progressFFB = ($palmPlan > 0) ? ($this->totalPalmOfDate / $palmPlan) * 100 : 0;
        $this->progressMaxPrice2 = ($this->AvgPrice > 0 && $avgPrice1 > 0)
            ? ($this->AvgPrice / $avgPrice1) * 100
            : 0;
        $this->progressAvg = ($this->progressMaxPrice2 > 0) ? (100 - $this->progressMaxPrice2) : 0;
        $this->progressItem = ($listPlan > 0) ? ($this->countRamOfDate / $listPlan) * 100 : 0;
        // โหลดข้อมูลที่จำเป็น
        $webappPOInvs = WebappPOInv::whereDate('DocuDate', $this->selectedDate)
            ->orderBy('POInvID', 'desc')
            ->paginate(10);
        $this->vendors = EMVendor::select('VendorCode', 'VendorName')
            ->orderBy('VendorName', 'asc')
            ->distinct() // ป้องกันค่าซ้ำ
            ->get();

        $POInvDTCars = POInvDTCar::limit(10)->get();
        $setPriceScalers = SetPriceScaler::orderBy('id', 'desc')->paginate(5);
        $vendorCarIDs = WebappPOInv::distinct()->pluck('VendorCarID');



        $dailyGoodNet = WebappPOInv::selectRaw('
            YEAR(DocuDate) as year,
            MONTH(DocuDate) as month,
            DAY(DocuDate) as day,
            SUM(GoodNet) as total_goodnet
        ')
            ->whereYear('DocuDate', $this->selectedYear) // กรองปีที่เลือก
            ->whereMonth('DocuDate', $this->selectedMonth) // กรองเดือนที่เลือก
            ->groupByRaw('YEAR(DocuDate), MONTH(DocuDate), DAY(DocuDate)')
            ->orderByRaw('YEAR(DocuDate) ASC, MONTH(DocuDate) ASC, DAY(DocuDate) ASC')
            ->get();
        // อัปเดตข้อมูลสำหรับกราฟ
        $this->categoriesGD = $dailyGoodNet->pluck('day')->toArray();
        $this->dataSeriesGD = $dailyGoodNet->pluck('total_goodnet')->toArray();

        // $venders = EMVendor::select('VendorCode', 'VendorName')
        //     ->orderBy('VendorName', 'asc')
        //     ->distinct() // ป้องกันค่าซ้ำ
        //     ->get();

        // 1. ดึงข้อมูล Vendor ในจังหวัดที่ต้องการ
    //     $vendors = EMVendor::select('VendorCode', 'VendorName', 'Province')
    //         ->where(function ($query) {
    //             $query->where('Province', 'LIKE', '%นครราชสีมา%')
    //                 ->orWhere('Province', 'LIKE', '%บุรีรัมย์%')
    //                 ->orWhere('Province', 'LIKE', '%สุรินทร์%')
    //                 ->orWhere('Province', 'LIKE', '%ศรีสะเกษ%')
    //                 ->orWhere('Province', 'LIKE', '%อุบลราชธานี%')
    //                 ->orWhere('Province', 'LIKE', '%อำนาจเจริญ%');
    //         })
    //         ->orderBy('VendorName', 'asc')
    //         ->distinct()
    //         ->get();

    //     // 2. ดึงข้อมูลยอดขายปี 2024
    //     $sumVendors = WebappPOInv::selectRaw('
    //     VendorCode,
    //     YEAR(DocuDate) as year,
    //     MONTH(DocuDate) as month,
    //     DAY(DocuDate) as day,
    //     SUM(GoodNet) as total_goodnet
    // ')
    //         ->whereYear('DocuDate', 2025) // ปี 2024
    //         ->whereIn('VendorCode', $vendors->pluck('VendorCode')) // เฉพาะ Vendor ที่เลือก
    //         ->groupByRaw('VendorCode, YEAR(DocuDate), MONTH(DocuDate), DAY(DocuDate)')
    //         ->orderByRaw('YEAR(DocuDate) ASC, MONTH(DocuDate) ASC, DAY(DocuDate) ASC')
    //         ->get();
    //     // 3. จัดกลุ่มข้อมูลสรุปผล
    //     $reportData = [];

    //     // จัดกลุ่ม Vendor ตามจังหวัด
    //     $provinceGroups = $vendors->groupBy(function ($vendor) {
    //         if (str_contains($vendor->Province, 'นครราชสีมา')) return 'นครราชสีมา';
    //         if (str_contains($vendor->Province, 'บุรีรัมย์')) return 'บุรีรัมย์';
    //         if (str_contains($vendor->Province, 'สุรินทร์')) return 'สุรินทร์';
    //         if (str_contains($vendor->Province, 'ศรีสะเกษ')) return 'ศรีสะเกษ';
    //         if (str_contains($vendor->Province, 'อุบลราชธานี')) return 'อุบลราชธานี';
    //         if (str_contains($vendor->Province, 'อำนาจเจริญ')) return 'อำนาจเจริญ';
    //         return 'อื่นๆ';
    //     });

    //     // สรุปผลตามจังหวัด
    //     foreach ($provinceGroups as $province => $vendorGroup) {
    //         $vendorCodes = $vendorGroup->pluck('VendorCode');

    //         $provincePurchase = $sumVendors->whereIn('VendorCode', $vendorCodes);

    //         $reportData[$province] = [
    //             'vendor_count' => $vendorGroup->count(),
    //             'total_Purchase' => $provincePurchase->sum('total_goodnet'),
    //             'monthly_Purchase' => $provincePurchase->groupBy('month')->map->sum('total_goodnet'),
    //             'vendors' => $vendorGroup->map(function ($vendor) use ($sumVendors) {
    //                 $vendorPurchase = $sumVendors->where('VendorCode', $vendor->VendorCode);
    //                 return [
    //                     'code' => $vendor->VendorCode,
    //                     'name' => $vendor->VendorName,
    //                     'total_Purchase' => $vendorPurchase->sum('total_goodnet'),
    //                     'daily_Purchase' => $vendorPurchase->groupBy('day')->map->sum('total_goodnet')
    //                 ];
    //             })
    //         ];
    //     }

        return view('livewire.rpo.report-POInv-live', [
            'webappPOInvs' => $webappPOInvs,
            'POInvDTCars' => $POInvDTCars,
            'setPriceScalers' => $setPriceScalers,
            'vendorCarIDs' => $vendorCarIDs,
            'sumVendors' => $sumVendors,
            'formattedDates' => $formattedDates,
            'avgPrices' => $avgPrices,
            // 'reportData' => $reportData,

        ]);
    }

    public function exportExcel()
    {
        $this->showModal = false;
        $this->isLoading = true; // เริ่มโหลด
        $this->loadingMessage = 'กำลังโหลดข้อมูล...';
        $this->selectedDate = Carbon::now()->format('Y-m-d');
        $webappPOInvs = WebappPOInv::with('empVendor')
            ->whereBetween('DocuDate', [$this->DateStart, $this->DateEnd])
            ->get(); // ดึงข้อมูลพร้อมความสัมพันธ์

        $this->isLoading = false;

        return response()->streamDownload(function () use ($webappPOInvs) {
            (new FastExcel($webappPOInvs))->export('php://output', function ($POInv) {

                return [
                    'รหัสบิล' => $POInv->BillID,
                    'วันที่' => $POInv->DocuDate ? (new DateTime($POInv->DocuDate))->format('d-m-Y') : null,
                    'ประเภทรถ' => $POInv->TypeCarID,
                    'ทะเบียนรถ' => $POInv->VendorCarID,
                    'น้ำหนักขาเข้า' => $POInv->GoodIB,
                    'น้ำหนักขาออก' => $POInv->GoodOB,
                    'น้ำหนักสุทธิ' => $POInv->GoodNet,
                    'ราคา' => $POInv->Price1,
                    'ยอดเงิน' => $POInv->Amnt1,
                    'เกรด' => $POInv->Grade,
                    'เจือปน' => $POInv->Impurity,
                    'รหัสลูกค้า' => $POInv->VendorCode ?? '',
                    'ชื่อลูกค้า' => $POInv->empVendor->VendorName ?? '',
                    'รหัสกลุ่มลูกค้า' => $POInv->empVendor->VendorGroupID ?? '',
                    'ชื่อกลุ่มลูกค้า' => ($POInv->empVendor->VendorGroupID ?? null) == 1000 ? 'เกษตรกร' : 'ลานเท',
                    'ที่อยู่กลุ่มลูกค้า' => collect([
                        optional($POInv->empVendor)->ContAddr1,
                        optional($POInv->empVendor)->ContDistrict,
                        optional($POInv->empVendor)->ContAmphur,
                        optional($POInv->empVendor)->ContProvince,
                        optional($POInv->empVendor)->ContPostCode,
                    ])->filter()->implode(' '),
                    'บ้านเลขที่' => $POInv->empVendor->ContAddr1 ?? '',
                    'ตำบล' => $POInv->empVendor->ContDistrict ?? '',
                    'อำเภอ' => $POInv->empVendor->ContAmphur ?? '',
                    'จังหวัด' => $POInv->empVendor->ContProvince ?? '',
                    'รหัสไปรษณีย์' => $POInv->empVendor->ContPostCode ?? '',

                ];
            });
        }, sprintf('RPO-%s-%s.xlsx', date('Y-m-d'), uniqid()));
    }
}
