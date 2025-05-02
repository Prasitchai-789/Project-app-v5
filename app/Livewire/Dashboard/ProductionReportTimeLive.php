<?php

namespace App\Livewire\Dashboard;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\MAR\SalesPlan;
use App\Models\PRO\Production;
use App\Models\WIN\WebappPOInv;
use App\Models\PRO\CountTrainHD;
use Illuminate\Support\Facades\DB;
use App\Models\Dashboard\StockRecord;

class ProductionReportTimeLive extends Component
{

    public $startDate;
    public $endDate;
    public $selectedDate;
    public $subDate;
    public $ItemOfDate = 0;
    public $totalPalmOfDate = 0;
    public $sumPickup = 0;
    public $progressGoodNet = 0;
    public $progressCTAmnt = 0;
    public $cpo_total;
    public $Production;
    public $lastMonthEndDate;
    public $selectedSubDate;


    public function render()
    {
        $this->selectedDate = date('Y-m-d');
        $this->selectedSubDate = Carbon::parse($this->selectedDate)->subDay()->format('Y-m-d');

        $startDate7 = Carbon::parse($this->selectedSubDate)->subDays(6); // ย้อนหลัง 6 วัน
        $startDateFor8 = Carbon::parse($this->selectedSubDate)->subDays(7); // ย้อนหลัง 6 วัน
        $this->subDate = Carbon::parse($this->selectedSubDate)->subDay()->format('Y-m-d');

        $startDate = Carbon::parse($this->selectedSubDate)->subDays(); // ย้อนหลัง 1 วัน
        $startDateFor = Carbon::parse($this->selectedSubDate)->subDays(1); // ย้อนหลัง 2 วัน
        $endDate = Carbon::parse($this->selectedSubDate); // วันที่เลือก

        $dateStart = Carbon::now()->subDays(7)->startOfDay(); // วันที่ 7 วันก่อน เวลา 00:00:00
        $dateEnd = Carbon::now()->subDays()->endOfDay(); // วันนี้ เวลา 23:59:59



        $webappPOInvQuery = WebappPOInv::whereDate('DocuDate', $this->selectedSubDate)->get();

        $stockRecord = StockRecord::whereDate('record_date', $this->selectedSubDate)
            ->get();



        $goodMap = [
            2147 => 'cpo_total',
            2152 => 'pkn',
            2151 => 'shell',
            2149 => 'efb',
        ];

        $productionSummary7Days = [];

        foreach ($goodMap as $goodID => $stockField) {
            try {
                $netWei = SalesPlan::whereBetween('SOPDate', [$startDate7, $endDate])
                    ->where('GoodID', $goodID)
                    ->sum('NetWei');

                $stockToday = StockRecord::whereDate('record_date', $this->selectedSubDate)
                    ->value($stockField) ?? 0;

                $stockYesterday = StockRecord::whereDate('record_date', $startDateFor8)
                    ->value($stockField) ?? 0;

                $production = $netWei + $stockToday - $stockYesterday;

                $FFBGoodQty = Production::whereBetween('Date', [$startDate7, $endDate])
                    ->sum('FFBGoodQty') * 1000;

                $yeild = ($FFBGoodQty > 0)
                    ? ($production / $FFBGoodQty) * 100
                    : 0;

                $productionSummary7Days[$goodID] = [
                    'GoodID' => $goodID,
                    'NetWei' => $netWei,
                    'StockToday' => $stockToday,
                    'StockYesterday' => $stockYesterday,
                    'Production' => $production,
                    'FFBGoodQty' => $FFBGoodQty,
                    'Yeild' => $yeild,
                ];
            } catch (\Throwable $e) {
                logger()->error("Error in 7-day summary for GoodID {$goodID}: " . $e->getMessage());
            }
        }

        $productionTimeSummaries = [];

        foreach ($goodMap as $goodID => $stockField) {
            try {
                $netWei = SalesPlan::whereDate('SOPDate', $this->selectedDate)
                    ->where('GoodID', $goodID)
                    ->sum('NetWei');

                $stockToday = StockRecord::whereDate('record_date', $this->selectedSubDate)
                    ->value($stockField) ?? 0;

                $stockYesterday = StockRecord::whereDate('record_date', $endDate)
                    ->value($stockField) ?? 0;

                $FFBGoodQty = Production::whereDate('Date', $this->selectedSubDate)
                    ->sum('FFBGoodQty') * 1000;


                $sumPickup = CountTrainHD::whereDate('created_at', $this->selectedDate)
                    ->sum('CTAmnt') ?? 0;

                $sumFFBGood7 = Production::whereBetween('Date', [$dateStart, $dateEnd])
                    ->sum('FFBGoodQty') ?? 0;

                $shiftASum = Production::whereBetween('Date', [$dateStart, $dateEnd])->sum('ShiftA') ?? 0;
                $shiftBSum = Production::whereBetween('Date', [$dateStart, $dateEnd])->sum('ShiftB') ?? 0;
                $shiftCSum = Production::whereBetween('Date', [$dateStart, $dateEnd])->sum('Shift3') ?? 0;

                $sumPickup7 = $shiftASum + $shiftBSum + $shiftCSum;
                $avgPickup = ($sumFFBGood7 / $sumPickup7) * 1000;

                $sumFFBProcess = $sumPickup * ($avgPickup);
                $production = ($sumFFBProcess > 0)
                    ? ( $sumFFBProcess * $productionSummary7Days[$goodID]['Yeild']) / 100
                    : 0;

                $stockToday = $stockYesterday + $production - $netWei;

                $productionTimeSummaries[] = [
                    'GoodID' => $goodID,
                    'NetWei' => $netWei,
                    'StockToday' => $stockToday,
                    'StockYesterday' => $stockYesterday,
                    'Production' => $production,
                ];


            } catch (\Throwable $e) {
                logger()->error("Error in daily summary for GoodID {$goodID}: " . $e->getMessage());
            }
        }

        return view('livewire.dashboard.production-report-time-live', [
            'webappPOInvQuery' => $webappPOInvQuery,
            'stockRecord' => $stockRecord,
            'productionTimeSummaries' => $productionTimeSummaries,

        ]);
    }
}
