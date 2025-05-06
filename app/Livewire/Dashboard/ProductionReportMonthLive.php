<?php

namespace App\Livewire\Dashboard;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\MAR\SalesPlan;
use App\Models\PRO\Production;
use App\Models\WIN\WebappPOInv;
use Illuminate\Support\Facades\DB;
use App\Models\Dashboard\StockRecord;

class ProductionReportMonthLive extends Component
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
        $startDate = Carbon::parse($this->selectedDate)->startOfMonth()->format('Y-m-d');
        $endDate = Carbon::parse($this->selectedDate); // วันที่เลือก
        $this->subDate = Carbon::parse($this->selectedDate)->subDay()->format('Y-m-d');

        $this->lastMonthEndDate = Carbon::parse($this->selectedDate)
            ->subMonth()
            ->endOfMonth()
            ->format('Y-m-d');


        $webappPOInvQuery = WebappPOInv::whereDate('DocuDate', $this->selectedDate)->get();

        $stockRecord = StockRecord::whereDate('record_date', $this->selectedDate)
            ->get();


        $goodMap = [
            2147 => 'cpo_total',
            2152 => 'pkn',
            2151 => 'shell',
            2149 => 'efb',
        ];


        $productionSummaryMonth = [];

        foreach ($goodMap as $goodID => $stockField) {
            try {
                $netWei = SalesPlan::whereBetween('SOPDate', [$startDate, $endDate])
                    ->where('GoodID', $goodID)
                    ->sum('NetWei');

                $stockToday = StockRecord::whereDate('record_date', $this->selectedDate)
                    ->value($stockField) ?? 0;

                $stockYesterday = StockRecord::whereDate('record_date', $this->lastMonthEndDate)
                    ->value($stockField) ?? 0;

                $production = $netWei + $stockToday - $stockYesterday;

                $FFBGoodQty = Production::whereBetween('Date', [$startDate, $endDate])
                    ->sum('FFBGoodQty') * 1000;

                $yield = ($FFBGoodQty > 0)
                    ? ($production / $FFBGoodQty) * 100
                    : 0;

                $productionSummaryMonth[$goodID] = [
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


        return view('livewire.dashboard.production-report-month-live', [
            'webappPOInvQuery' => $webappPOInvQuery,
            'stockRecord' => $stockRecord,
            'productionSummaryMonth' => $productionSummaryMonth,

        ]);
    }
}
