<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\HRE\Employee;
use App\Models\PRO\Production;

class DashboardLive extends Component
{
    public $totalRevenue, $totalCost, $netProfit;
    public $totalPalmIn, $cpoOutput, $oer;
    public $cpoSales, $avgPricePerTon;
    public $capacityUtilization;
    public $cashFlow;
    public $manpowerCount;
    public $monthlySalesData, $monthlyCostData, $oerComparisonData, $cashFlowData;

    public function mount()
    {
        $this->totalPalmIn = 739760;
        $this->cpoOutput = 288610;
        $this->oer = ($this->cpoOutput / max($this->totalPalmIn, 1)) * 100;

        $this->totalRevenue = 10101350;
        $this->totalCost = 10;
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
        return view('livewire.dashboard.dashboard-live');
    }
}
