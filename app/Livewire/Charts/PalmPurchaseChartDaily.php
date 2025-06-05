<?php

namespace App\Livewire\Charts;

use Carbon\Carbon;
use Livewire\Component;
use App\Services\PalmPurchaseReportService;

class PalmPurchaseChartDaily extends Component
{
    public $chartData = [];
    public $selectedDate;
    public $startDate;
    public $endDate;
    public $selectedMonth;
    public $monthNumber;

    public function mount()
    {
        $this->selectedMonth = 6;
        $this->selectedDate = now()->toDateString();
        $this->setMonth();
    }

    public function setMonth()
    {
        if (empty($this->selectedMonth)) {
            $this->selectedMonth = now()->month;
        }
        $year = now()->year;

        $date = Carbon::createFromDate($year, $this->selectedMonth, 1);

        $this->startDate = $date->startOfMonth()->format('Y-m-d');
        $this->endDate = $date->endOfMonth()->format('Y-m-d');
        $this->loadData();
    }

    public function loadData()
    {
        $service = new PalmPurchaseReportService();
        $palmPurchaseDaily = $service->getDailyBreakdown($this->startDate, $this->endDate);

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
        return view('livewire.charts.palm-purchase-chart-daily');
    }
}
