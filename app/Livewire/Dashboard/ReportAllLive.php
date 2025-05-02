<?php

namespace App\Livewire\Dashboard;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\MAR\SalesPlan;
use App\Models\PRO\Production;
use App\Models\WIN\WebappPOInv;
use App\Models\PRO\CountTrainDT;
use App\Models\PRO\CountTrainHD;
use Illuminate\Support\Facades\DB;
use App\Models\Dashboard\StockRecord;

class ReportAllLive extends Component
{

    public WebappPOInv $webappPOInv;
    public $selectedDate;
    public $subDate;
    public $ItemOfDate = 0;
    public $totalPalmOfDate = 0;
    public $sumPickup = 0;
    public $progressGoodNet = 0;
    public $progressCTAmnt = 0;
    public $sumFFBProcess = 0;
    public $maxProduction = 0;
    public $progressFFBProcess = 0;
    public $ramFFB = 0;
    public $FFBRemain = 0;
    public $sumPalms = 0;
    public $cpo = 0;
    public $pkn = 0;
    public $shell = 0;
    public $efb = 0;
    public $startTime;
    public $endTime;
    public $startTimeInHours;
    public $startTimeInMinutes;
    public $formattedTime;
    public $lastMonthEndDate;
    public $yeild7Day = 0;
    public $avgPickup = 0;
    // public $categories = []; // ข้อมูลวัน
    // public $dataSeries = []; // ข้อมูล products


    public function render()
    {
        $this->selectedDate = date('Y-m-d');
        $selectedDate = Carbon::parse($this->selectedDate)->subDay()->format('Y-m-d');
        $startDate = Carbon::parse($selectedDate)->subDays(6); // ย้อนหลัง 6 วัน
        $startDateFor = Carbon::parse($selectedDate)->subDays(7); // ย้อนหลัง 6 วัน
        $endDate = Carbon::parse($selectedDate); // วันที่เลือก
        $subDate = Carbon::parse($this->selectedDate)->subDay()->format('Y-m-d');

        $goodMap = [
            2147 => 'cpo_total',
            2152 => 'pkn',
            2151 => 'shell',
            2149 => 'efb',
        ];


        foreach ($goodMap as $goodID => $stockField) {
            $netWei = SalesPlan::whereDate('SOPDate', $selectedDate)
                ->where('GoodID', $goodID)
                ->sum('NetWei');

            $stockToday = StockRecord::whereDate('record_date', $selectedDate)
                ->value($stockField);

            $stockYesterday = StockRecord::whereDate('record_date', $subDate)
                ->value($stockField);

            $production = $netWei + ($stockToday ?? 0) - ($stockYesterday ?? 0);

            $productionSummaries[] = [
                'GoodID' => $goodID,
                'NetWei' => $netWei,
                'StockToday' => $stockToday ?? 0,
                'StockYesterday' => $stockYesterday ?? 0,
                'Production' => $production,
            ];
        }

        $productionSummary7Days = [];

        foreach ($goodMap as $goodID => $stockField) {
            $netWei = SalesPlan::whereBetween('SOPDate', [$startDate, $endDate])
                ->where('GoodID', $goodID)
                ->sum('NetWei');

            $stockToday = StockRecord::whereDate('record_date', $selectedDate)
                ->value($stockField);

            $stockYesterday = StockRecord::whereDate('record_date', $startDateFor)
                ->value($stockField);

            $production = $netWei + ($stockToday ?? 0) - ($stockYesterday ?? 0);

            $FFBGoodQty = Production::whereBetween('Date', [$startDate, $endDate])
                ->sum('FFBGoodQty') * 1000 ;

            $yeild =  (($netWei + ($stockToday ?? 0) - ($stockYesterday ?? 0)) /$FFBGoodQty);

            $productionSummary7Days[] = [
                'GoodID' => $goodID,
                'NetWei' => $netWei,
                'StockToday' => $stockToday ?? 0,
                'StockYesterday' => $stockYesterday ?? 0,
                'Production' => $production,
                'FFBGoodQty' => $FFBGoodQty,
                'Yeild' => $yeild,
            ];
        }


        $dailySums = WebappPOInv::selectRaw("CONVERT(DATE, DocuDate) as DocuDate, SUM(GoodNet) as total")
            ->groupBy(DB::raw("CONVERT(DATE, DocuDate)"))
            ->get();
        // ค่าผลรวมที่มากที่สุด
        $maxGoodNet = $dailySums->max('total');

        $this->lastMonthEndDate = Carbon::parse($this->selectedDate)
        ->subMonth()
        ->endOfMonth()
        ->format('Y-m-d');

        $webappPOInvQuery = WebappPOInv::whereDate('DocuDate', $this->selectedDate)->get();

        $this->startTime = CountTrainDT::whereDate('created_at', $this->selectedDate)
            ->where('CTList', 1)
            ->whereTime('created_at', '>=', '08:00:00')
            ->orderBy('created_at', 'asc') // เรียงลำดับจากเก่าไปใหม่
            ->value('created_at');
        $endTime = CountTrainDT::whereDate('created_at', $this->selectedDate)
            ->latest('created_at')
            ->first();  // ใช้ first() เพื่อดึงแถวแรกจากการเรียงลำดับตามวันที่
        $this->startTime = $this->startTime ? Carbon::parse($this->startTime)->format('H:i:s') : '00:00:00';

        $this->startTime = Carbon::parse($this->startTime); // แปลง startTime ให้เป็น Carbon instance
        $this->endTime = $endTime ? Carbon::parse($endTime->created_at) : null; // แปลง startTime ให้เป็น Carbon instance

        $this->FFBRemain = (int) Production::whereDate('Date', $this->subDate)->value('FFBRemain') * 1000 ?? 0;
        // นับจำนวน Item ที่ไม่มีค่า Amnt2
        $this->ItemOfDate = $webappPOInvQuery->whereNull('Amnt2')->count();

        // คำนวณค่าต่าง ๆ จาก Collection ลดการ Query ซ้ำ
        $this->totalPalmOfDate = $webappPOInvQuery->sum('GoodNet') + ($this->FFBRemain);
        $this->sumPalms = $webappPOInvQuery->sum('GoodNet');


        $start = Carbon::parse($this->selectedDate . ' 08:00:00');
        $end = Carbon::parse($this->selectedDate)->addDay()->startOfDay();

        $this->sumPickup = CountTrainHD::whereDate('created_at',$this->selectedDate)
            ->sum('CTAmnt') ?? 0;

        // $this->sumPickup = CountTrainHD::whereDate('created_at', $this->selectedDate)->sum('CTAmnt') ?? 0;


        $diffInHours = $this->startTime->diffInHours(Carbon::now()); // คำนวณความแตกต่างเป็นชั่วโมง
        // $diffInHours = $this->startTime->diffInHours($this->endTime); // คำนวณความแตกต่างเป็นชั่วโมง
        $diffInMinutes = $this->startTime->diffInMinutes(Carbon::now()) % 60; // คำนวณความแตกต่างเป็นนาที

        // หากต้องการแสดงผลลัพธ์
        $this->startTimeInHours = $diffInHours;
        $this->startTimeInMinutes = $diffInMinutes;

        $hours = floor($diffInHours);

        // แปลงเป็นนาที
        $minutes = round(($diffInHours - $hours) * 60);

        // แสดงผลในรูปแบบ "ชั่วโมง : นาที"
        $this->formattedTime = $hours . ' : ' . str_pad($minutes, 2, '0', STR_PAD_LEFT);


        $dailySumPickup = CountTrainHD::selectRaw("CONVERT(DATE, created_at) as created_at, SUM(CTAmnt) as total")
            ->groupBy(DB::raw("CONVERT(DATE, created_at)"))
            ->get();

        $maxCTAmnt = $dailySumPickup->max('total');





        $dateStart = Carbon::now()->subDays(7)->startOfDay(); // วันที่ 7 วันก่อน เวลา 00:00:00
        $dateEnd = Carbon::now()->subDays()->endOfDay(); // วันนี้ เวลา 23:59:59

        $sumFFBGood7 = Production::whereBetween('Date', [$dateStart, $dateEnd])
            ->sum('FFBGoodQty') ?? 0;

        $shiftASum = Production::whereBetween('Date', [$dateStart, $dateEnd])->sum('ShiftA') ?? 0;
        $shiftBSum = Production::whereBetween('Date', [$dateStart, $dateEnd])->sum('ShiftB') ?? 0;
        $shiftCSum = Production::whereBetween('Date', [$dateStart, $dateEnd])->sum('Shift3') ?? 0;

        $sumPickup7 = $shiftASum + $shiftBSum + $shiftCSum;
        $this->avgPickup = ($sumFFBGood7 / $sumPickup7)*1000;

        $this->sumFFBProcess = $this->sumPickup * ($this->avgPickup);
        $this->ramFFB = $this->totalPalmOfDate - $this->sumFFBProcess;

        $this->maxProduction = Production::max('FFBGoodQty');

        // คำนวณ CPO, PKN, Shell, EFB

        $this->cpo = $this->sumFFBProcess * $productionSummary7Days[0]['Yeild'] ;
        $this->pkn = $this->sumFFBProcess * $productionSummary7Days[1]['Yeild'];
        $this->shell = $this->sumFFBProcess * $productionSummary7Days[2]['Yeild'];
        $this->efb = $this->sumFFBProcess * $productionSummary7Days[3]['Yeild'];
        $categories = ["CPO", "PKN", "Shell", "EFB"];
        $dataSeries = [$this->cpo, $this->pkn, $this->shell, $this->efb];

         // คำนวณ Progress Bar
         $this->progressGoodNet = ($this->totalPalmOfDate / $maxGoodNet) * 100;
         $this->progressCTAmnt = ($this->sumPickup / $maxCTAmnt) * 100;
         $this->progressFFBProcess = ($this->sumFFBProcess / ($this->maxProduction * 1000)) * 100;
         $this->yeild7Day = $productionSummary7Days[0]['Yeild'] * 100;

        return view('livewire.dashboard.report-all-live', [
            'totalPalmOfDate' => $this->totalPalmOfDate,
            'sumPickup' => $this->sumPickup,
            'maxGoodNet' => $maxGoodNet,
            'categories' => $categories,
            'dataSeries' => $dataSeries,
        ]);
    }
}
