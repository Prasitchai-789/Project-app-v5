<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\HRE\Employee;
use App\Models\PRO\Production;
use App\Services\ProductionService;
use App\Services\PalmPurchaseService;
use App\Services\FinancialReportService;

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

    public function mount()
    {

        $year = 2025;
        $month = 4;

        $startDate = \Carbon\Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = \Carbon\Carbon::create($year, $month, 1)->endOfMonth();

        $reportService = new FinancialReportService();
        $this->reportData = $reportService->generateReport($year, $month);
    //    dd($this->reportData['revenue']['data']);



        $purchaseService = new PalmPurchaseService();

        // ข้อมูลรายปี
        $yearlySummary = $purchaseService->getYearlySummary($year);

        // ข้อมูลรายเดือน
        $monthlySummary = $purchaseService->getMonthlySummary($year, $month);

        // ข้อมูลล่าสุด
        $latestDate = $purchaseService->getLatestDocumentDate();


        $goodMap = [
            2147 => 'cpo_total',
            2152 => 'pkn',
            2151 => 'shell',
            2149 => 'efb',
        ];

        $productionServiceDay = new ProductionService();
        $dailyData = [];

        foreach ($goodMap as $goodID => $stockField) {
            $dailyData[$goodID] = $productionServiceDay->getDailyProductionData(
                $goodID,
                $stockField,
                $startDate,
                $endDate
            );
        }

        $productionService = new ProductionService($startDate, 'month');

        $productionSummaryMonth = $productionService->getProductionSummary($goodMap);
        // dd($productionSummaryMonth);


        $this->totalPalmIn = $monthlySummary['total_palm_with_amnt2'];
        $this->avgPricePerTonFFB = $monthlySummary['avg_price'];
        $this->PriceFFB = $monthlySummary['total_amnt2'] / 1000000;

        $this->production = $productionSummaryMonth['data'][2147]['FFBGoodQty'];

        $this->cpoOutput = $productionSummaryMonth['data'][2147]['Production'];
        $this->cpoYield = $productionSummaryMonth['data'][2147]['Yield'];
        $this->cpoWeiSale = $productionSummaryMonth['data'][2147]['NetWei'];
        $this->cpoPriceSale = $this->reportData['revenue']['data'][4010]['summaryAmnt'][0]['total_cr'] ?? 0;

        $this->costCPO = ( $this->avgPricePerTonFFB / $this->cpoYield ) * 100 ;

        $this->pknOutput = $productionSummaryMonth['data'][2152]['Production'];
        $this->pknYield = $productionSummaryMonth['data'][2152]['Yield'];
        $this->pknWeiSale = $productionSummaryMonth['data'][2152]['NetWei'];
        $this->pknPriceSale = $this->reportData['revenue']['data'][4012]['summaryAmnt'][0]['total_cr'] ?? 0;

        $this->shellOutput = $productionSummaryMonth['data'][2151]['Production'];
        $this->shellYield = $productionSummaryMonth['data'][2151]['Yield'];
        $this->shellWeiSale = $productionSummaryMonth['data'][2151]['NetWei'];
        $this->shellPriceSale = $this->reportData['revenue']['data'][4023]['summaryAmnt'][0]['total_cr'] ?? 0;

        $this->efbOutput = $productionSummaryMonth['data'][2149]['Production'];
        $this->efbYield = $productionSummaryMonth['data'][2149]['Yield'];
        $this->efbWeiSale = $productionSummaryMonth['data'][2149]['NetWei'];
        $this->efbPriceSale = $this->reportData['revenue']['data'][4025]['summaryAmnt'][0]['total_cr'] ?? 0;




        $this->oer = ($this->cpoOutput / max($this->totalPalmIn, 1)) * 100;

        $this->totalRevenue = $this->reportData['revenue']['total_cr'];
        $this->totalCost = $this->reportData['purchase']['total_dr'] + $this->reportData['totalDr'];
        $this->netProfit = $this->totalRevenue - $this->totalCost;

        $this->cpoSales = 288610;
        $this->avgPricePerTon = 35;

        $this->capacityUtilization = 800000 * 100;
        $this->cashFlow = $this->totalRevenue - 800000;

        $this->manpowerCount = Employee::count();

        // Chart data sample
        $this->monthlySalesData = [
            ['name' => 'ยอดขาย', 'data' => [100000, 120000, 95000, 150000], 'categories' => ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.']]
        ];
        $this->monthlyCostData = [
            ['name' => 'ต้นทุนรวม', 'data' => [70000, 80000, 76000, 90000], 'categories' => ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.']]
        ];
        $this->oerComparisonData = [
            ['name' => 'OER', 'data' => [18.5, 19.0, 18.8, 19.3], 'categories' => ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.']]
        ];
        $this->cashFlowData = [
            ['name' => 'กระแสเงินสด', 'data' => [30000, 40000, 19000, 60000], 'categories' => ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.']]
        ];
    }
    public function render()
    {
        return view('livewire.dashboard.dashboard-live', [
            'reportData' => $this->reportData,
        ]);
    }
}
