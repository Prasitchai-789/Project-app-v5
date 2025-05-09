<?php

namespace App\Livewire\Dashboard;

use DateTime;
use Carbon\Carbon;
use Livewire\Component;
use App\Models\HRE\Employee;
use App\Services\FinancialReportService;
use App\Services\FinancialReportServiceR01;
use App\Services\PalmPurchaseReportService;
use App\Services\ProductionSaleReportService;

class DashboardLive extends Component
{
    public $totalRevenue, $totalCost, $netProfit;
    public $totalPalmIn, $cpoOutput, $oer;
    public $cpoSales, $avgPricePerTon;
    public $capacityUtilization;
    public $cashFlow;
    public $manpowerCount;
    public $reportData;
    public $avgPricePerTonFFB;
    public $PriceFFB;
    public $production;
    public $cpoYield;
    public $cpoWeiSale;
    public $cpoPriceSale;
    public $pknOutput;
    public $pknYield;
    public $pknWeiSale;
    public $pknPriceSale;
    public $shellOutput;
    public $shellYield;
    public $shellWeiSale;
    public $shellPriceSale;
    public $efbOutput;
    public $efbYield;
    public $efbWeiSale;
    public $efbPriceSale;
    public $costCPO;

    public $monthlySalesData, $monthlyCostData, $oerComparisonData, $cashFlowData;

    public $startDate;
    public $endDate;

    public function mount()
    {
        $year = now()->year;
        $this->startDate = Carbon::create($year, 1, 1)->startOfDay()->format('Y-m-d');
        $this->endDate = now()->subMonthNoOverflow()->endOfMonth()->format('Y-m-d');
        // $this->startDate = '2025-03-01';
        // $this->endDate = '2025-03-31';
    }
    public function setDate()
    {
        $this->validate([
            'startDate' => 'required|date',
            'endDate' => 'required|date|after_or_equal:startDate',
        ]);
    }
    public function render()
    {
        $reportService = new FinancialReportService();
        $this->reportData = $reportService->generateReport(null, null, $this->startDate, $this->endDate);
        // dd($this->reportData['purchase']['total_dr']);

        $monthlyRevenue = [];

        $currentMonth = date('n') - 1; // เช่น ถ้าวันนี้เป็น พฤษภาคม จะได้ 5

        for ($month = 1; $month <= $currentMonth; $month++) {
            $reportDataChart = $reportService->generateReport(date('Y'), $month);

            $monthlyRevenue[] = [
                'month' => $month,
                'revenue' => $reportDataChart['revenue'] ?? ['total_cr' => 0],
                'purchase' => $reportDataChart['purchase'] ?? ['total_dr' => 0],
                'totalExpensesDr' => $reportDataChart['totalExpensesDr'] ?? 0,
                'totalDr' => $reportDataChart['totalDr'] ?? 0,
            ];
        }

        $labels = [];
        $revenueDataChart = [];
        $ExpensesDataChart = [];
        $totalDataChart = [];
        $purchaseDataChart = [];

        foreach ($monthlyRevenue as $data) {
            $labels[] = DateTime::createFromFormat('!m', $data['month'])->format('M'); // เช่น Jan, Feb, ...
            $revenueDataChart[] = $data['revenue']['total_cr'] ?? 0;
            $purchaseDataChart[] = $data['purchase']['total_dr'] ?? 0;
            $ExpensesDataChart[] = $data['totalExpensesDr'] ?? 0;
            $totalDataChart[] = $data['totalDr'] ?? 0;
        }

        $service = new PalmPurchaseReportService();
        $dailyData = $service->getDailyBreakdown($this->startDate, $this->endDate);


        $service = new PalmPurchaseReportService(null, 'range', $this->startDate, $this->endDate);
        $monthlySummary = $service->getDateRangeSummary($this->startDate, $this->endDate);


        $goodMap = [
            2147 => 'cpo_total',
            2152 => 'pkn',
            2151 => 'shell',
            2149 => 'efb',
        ];

        // $productionServiceDay = new ProductionService();

        // $dailyData = [];

        // foreach ($goodMap as $goodID => $stockField) {
        //     $dailyData[$goodID] = $productionServiceDay->getDailyProductionData(
        //         $goodID,
        //         $stockField,
        //         $startDate,
        //         $endDate
        //     );
        // }

        // $service = new ProductionSaleReportService(null, 'range', $this->startDate, $this->endDate);
        // $productionSummaryMonth = $service->getProductionSummary($goodMap);


        $this->totalPalmIn = $monthlySummary['total_palm_with_amnt2'];
        $this->avgPricePerTonFFB = $monthlySummary['avg_price'];
        $this->PriceFFB = array_sum($purchaseDataChart) / 1000000;

        // $this->production = $productionSummaryMonth['data'][2147]['FFBGoodQty'];

        // $this->cpoOutput = $productionSummaryMonth['data'][2147]['Production'];
        // $this->cpoYield = $productionSummaryMonth['data'][2147]['Yield'];
        // $this->cpoWeiSale = $productionSummaryMonth['data'][2147]['NetWei'];
        // $this->cpoPriceSale = $this->reportData['revenue']['data'][4010]['summaryAmnt'][0]['total_cr'] ?? 0;

        // $this->costCPO = ($this->avgPricePerTonFFB / $this->cpoYield) * 100;

        // $this->pknOutput = $productionSummaryMonth['data'][2152]['Production'];
        // $this->pknYield = $productionSummaryMonth['data'][2152]['Yield'];
        // $this->pknWeiSale = $productionSummaryMonth['data'][2152]['NetWei'];
        // $this->pknPriceSale = $this->reportData['revenue']['data'][4012]['summaryAmnt'][0]['total_cr'] ?? 0;

        // $this->shellOutput = $productionSummaryMonth['data'][2151]['Production'];
        // $this->shellYield = $productionSummaryMonth['data'][2151]['Yield'];
        // $this->shellWeiSale = $productionSummaryMonth['data'][2151]['NetWei'];
        // $this->shellPriceSale = $this->reportData['revenue']['data'][4023]['summaryAmnt'][0]['total_cr'] ?? 0;

        // $this->efbOutput = $productionSummaryMonth['data'][2149]['Production'];
        // $this->efbYield = $productionSummaryMonth['data'][2149]['Yield'];
        // $this->efbWeiSale = $productionSummaryMonth['data'][2149]['NetWei'];
        // $this->efbPriceSale = $this->reportData['revenue']['data'][4025]['summaryAmnt'][0]['total_cr'] ?? 0;




        $this->oer = ($this->cpoOutput / max($this->totalPalmIn, 1)) * 100;

        $this->totalRevenue = $this->reportData['revenue']['total_cr'];
        $this->totalCost = $this->reportData['purchase']['total_dr'] + $this->reportData['totalDr'];
        $this->netProfit = $this->totalRevenue - $this->totalCost;

        // $this->cpoSales = 288610;
        // $this->avgPricePerTon = 35;

        // $this->capacityUtilization = 800000 * 100;
        // $this->cashFlow = $this->totalRevenue - 800000;

        // $this->manpowerCount = Employee::count();


        return view('livewire.dashboard.dashboard-live', [
            'reportData' => $this->reportData,
            'labels' => $labels,
            'revenueDataChart' => $revenueDataChart,
            'ExpensesDataChart' => $ExpensesDataChart,
            'totalDataChart' => $totalDataChart,
            'purchaseDataChart' => $purchaseDataChart,
        ]);
    }
}
