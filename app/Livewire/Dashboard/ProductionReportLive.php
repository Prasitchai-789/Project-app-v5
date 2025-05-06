<?php

namespace App\Livewire\Dashboard;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\WIN\WebappPOInv;
use Illuminate\Support\Facades\DB;
use App\Models\Dashboard\StockRecord;
use App\Models\MAR\SalesPlan;
use App\Models\PRO\Production;

class ProductionReportLive extends Component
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


    public function render()
    {
        $this->selectedDate = date('Y-m-d');
        $this->selectedDate = Carbon::parse($this->selectedDate)->subDay()->format('Y-m-d');

        $startDate = Carbon::parse($this->selectedDate)->subDays(6); // ย้อนหลัง 6 วัน
        $startDateFor = Carbon::parse($this->selectedDate)->subDays(7); // ย้อนหลัง 6 วัน
        $endDate = Carbon::parse($this->selectedDate); // วันที่เลือก
        $this->subDate = Carbon::parse($this->selectedDate)->subDay()->format('Y-m-d');

        $this->lastMonthEndDate = Carbon::parse($this->selectedDate)
            ->subMonth()
            ->endOfMonth()
            ->format('Y-m-d');

        $dailySums = WebappPOInv::selectRaw("CONVERT(DATE, DocuDate) as DocuDate, SUM(GoodNet) as total")
            ->groupBy(DB::raw("CONVERT(DATE, DocuDate)"))
            ->get();

        $maxGoodNet = $dailySums->max('total');
        $webappPOInvQuery = WebappPOInv::whereDate('DocuDate', $this->selectedDate)->get();

        $stockRecord = StockRecord::whereDate('record_date', $this->selectedDate)
            ->get();


        $goodMap = [
            2147 => 'cpo_total',
            2152 => 'pkn',
            2151 => 'shell',
            2149 => 'efb',
        ];

        $productionSummaries = [];

        foreach ($goodMap as $goodID => $stockField) {
            try {
                $netWei = SalesPlan::whereDate('SOPDate', $this->selectedDate)
                    ->where('GoodID', $goodID)
                    ->sum('NetWei');

                $stockToday = StockRecord::whereDate('record_date', $this->selectedDate)
                    ->value($stockField) ?? 0;

                $stockYesterday = StockRecord::whereDate('record_date', $this->subDate)
                    ->value($stockField) ?? 0;

                $FFBGoodQty = Production::whereDate('Date', $this->selectedDate)
                    ->sum('FFBGoodQty') * 1000;

                $production = $netWei + $stockToday - $stockYesterday;

                $yield = ($FFBGoodQty > 0)
                    ? ($production / $FFBGoodQty) * 100
                    : 0;

                $productionSummaries[] = [
                    'GoodID' => $goodID,
                    'NetWei' => $netWei,
                    'StockToday' => $stockToday,
                    'StockYesterday' => $stockYesterday,
                    'Production' => $production,
                    'Yield' => $yield,
                ];
            } catch (\Throwable $e) {
                logger()->error("Error in daily summary for GoodID {$goodID}: " . $e->getMessage());
            }
        }


        $productionSummary7Days = [];

        foreach ($goodMap as $goodID => $stockField) {
            try {
                $netWei = SalesPlan::whereBetween('SOPDate', [$startDate, $endDate])
                    ->where('GoodID', $goodID)
                    ->sum('NetWei');

                $stockToday = StockRecord::whereDate('record_date', $this->selectedDate)
                    ->value($stockField) ?? 0;

                $stockYesterday = StockRecord::whereDate('record_date', $startDateFor)
                    ->value($stockField) ?? 0;

                $production = $netWei + $stockToday - $stockYesterday;

                $FFBGoodQty = Production::whereBetween('Date', [$startDate, $endDate])
                    ->sum('FFBGoodQty') * 1000;

                $yield = ($FFBGoodQty > 0)
                    ? ($production / $FFBGoodQty) * 100
                    : 0;

                $productionSummary7Days[$goodID] = [
                    'GoodID' => $goodID,
                    'NetWei' => $netWei,
                    'StockToday' => $stockToday,
                    'StockYesterday' => $stockYesterday,
                    'Production' => $production,
                    'FFBGoodQty' => $FFBGoodQty,
                    'Yield' => $yield,
                ];
            } catch (\Throwable $e) {
                logger()->error("Error in 7-day summary for GoodID {$goodID}: " . $e->getMessage());
            }
        }


        return view('livewire.dashboard.production-report-live', [
            'webappPOInvQuery' => $webappPOInvQuery,
            'stockRecord' => $stockRecord,
            'productionSummaries' => $productionSummaries,
            'productionSummary7Days' => $productionSummary7Days,

        ]);
    }
}
