<?php

namespace App\Livewire\GL;

use Carbon\Carbon;
use Livewire\Component;
use App\Services\FinancialReportService;

class ReportGLLive extends Component
{

    public $startDate;
    public $endDate;
    public function mount()
    {
        $year = now()->year;
        $this->startDate = Carbon::create($year, 1, 1)->startOfDay()->format('Y-m-d');
        $this->endDate = now()->subMonthNoOverflow()->endOfMonth()->format('Y-m-d');
        // $this->startDate = '2025-04-01';
        // $this->endDate = '2025-04-30';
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
        $reportData = $reportService->generateReport(null, null, $this->startDate, $this->endDate);

        return view('livewire.gl.report-gl-live', [
            'reportData' => $reportData
        ]);
    }
}
