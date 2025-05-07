<?php

namespace App\Livewire\GL;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\WIN\GLDT;
use App\Models\WIN\GLHD;
use App\Models\WIN\EMAcc;
use App\Services\FinancialService;
use Illuminate\Support\Facades\DB;
use App\Services\FinancialReportService;

class ReportGLLive extends Component
{

    public $startDate;
    public $endDate;
    public function mount()
    {
        $year = now()->year;
        $this->startDate = Carbon::create($year, 1, 1)->startOfDay();
        $this->endDate = now()->subDay();
    }
    public function render()
    {

        $reportService = new FinancialService();
        $reportData = $reportService->generateReport(null, null, $this->startDate, $this->endDate);

        // $report = $service->generateReport(2023, 5); // May 2023
        // $report = $service->generateReport(null, null, '2025-01-01', '2025-04-30'); // May 1-15, 2023
        // dd($report);
        // $report = $service->generateReport(202); // Entire year 2023
        // dd($report);


        return view('livewire.gl.report-gl-live', [
            'reportData' => $reportData
        ]);
    }
}
