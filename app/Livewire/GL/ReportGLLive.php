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
        $this->endDate = now()->subDay()->format('Y-m-d');
    }

    public function setDate()
    {
        $this->startDate;
        $this->endDate;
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
