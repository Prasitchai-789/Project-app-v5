<?php

namespace App\Livewire\GL;

use Livewire\Component;
use App\Models\WIN\GLDT;
use App\Models\WIN\GLHD;
use App\Models\WIN\EMAcc;
use Illuminate\Support\Facades\DB;
use App\Services\FinancialReportService;

class ReportGLLive extends Component
{
    public function render()
    {
        $year = 2025;
        $month = 5;
        $reportService = new FinancialReportService();
        $reportData = $reportService->generateReport($year, $month);
        //-----------------รายรับ-----------------//
        $AccIDMap = [
            4010 => 'น้ำมัน',
            4012 => 'เมล็ดใน',
            4023 => 'กะลาปาล์ม (เพียว)',
            4025 => 'ทะลายปาล์ม',
            4026 => 'ใยปาล์ม',
            4027 => 'ขี้เค้ก',
        ];

        $summaryRevenue = [];

        foreach ($AccIDMap as $AccID => $accField) {
            try {
                $summaryAmnt = GLDT::join('GLHD', 'GLDT.GLID', '=', 'GLHD.GLID')
                    ->join('EMAcc', 'GLDT.AccID', '=', 'EMAcc.AccID')
                    ->where('GLDT.AccID', $AccID)
                    ->whereYear('GLHD.DocuDate', $year)
                    ->whereMonth('GLHD.DocuDate', $month)
                    ->selectRaw('GLDT.AccID, EMAcc.AccName, SUM(GLDT.DrAmnt) AS total_dr, SUM(GLDT.CrAmnt) AS total_cr')
                    ->groupBy('GLDT.AccID', 'EMAcc.AccName')
                    ->orderByDesc('total_dr')
                    ->get();
                $summaryRevenue[$AccID] = [
                    'summaryAmnt' => $summaryAmnt,
                    'accountName' => $accField,
                ];
            } catch (\Throwable $e) {
                logger()->error("Error in 7-day summary for GoodID {$AccID}: " . $e->getMessage());
            }
        }

        // คำนวณผลรวมทั้งหมดแบบรวดเร็ว
        $revenueTotalDr = collect($summaryRevenue)->sum(function ($item) {
            return $item['summaryAmnt']->sum('total_dr');
        });

        $revenueTotalCr = collect($summaryRevenue)->sum(function ($item) {
            return $item['summaryAmnt']->sum('total_cr');
        });

        //-----------------จบ รายรับ-----------------//

        //-----------------รายจ่าย-----------------//
        $AccIDMap = [
            4054 => 'ผลปาล์มทะลาย',
        ];
        $summaryPalmPurchase = [];
        foreach ($AccIDMap as $AccID => $accField) {
            try {
                $summaryAmnt = GLDT::join('GLHD', 'GLDT.GLID', '=', 'GLHD.GLID')
                    ->join('EMAcc', 'GLDT.AccID', '=', 'EMAcc.AccID')
                    ->where('GLDT.AccID', $AccID)
                    ->whereYear('GLHD.DocuDate', $year)
                    ->whereMonth('GLHD.DocuDate', $month)
                    ->selectRaw('GLDT.AccID, EMAcc.AccName, SUM(GLDT.DrAmnt) AS total_dr, SUM(GLDT.CrAmnt) AS total_cr')
                    ->groupBy('GLDT.AccID', 'EMAcc.AccName')
                    ->orderByDesc('total_dr')
                    ->get();
                $summaryPalmPurchase[$AccID] = [
                    'summaryAmnt' => $summaryAmnt,
                    'accountName' => $accField
                ];
            } catch (\Throwable $e) {
                logger()->error("Error in 7-day summary for GoodID {$AccID}: " . $e->getMessage());
            }
        }

        //-----------------จบ รายจ่าย-----------------//

        //----------------- เงินเดือน + สวัสดิการ -----------------//

        $AccIDMap = [
            4067 => 'เงินเดือน - ฝ่ายผลิต',
            4116 => 'เงินเดือน - ฝ่ายสำนักงาน',
            4068 => 'ค่าล่วงเวลา-ฝ่ายผลิต',
            4118 => 'ค่าล่วงเวลา-ฝ่ายสำนักงาน',
            4069 => 'ค่าแรงเหมา',
            4070 => 'ค่าตำแหน่ง',
        ];
        $summarySalary = [];
        foreach ($AccIDMap as $AccID => $accField) {
            try {
                $summaryAmnt = GLDT::join('GLHD', 'GLDT.GLID', '=', 'GLHD.GLID')
                    ->join('EMAcc', 'GLDT.AccID', '=', 'EMAcc.AccID')
                    ->where('GLDT.AccID', $AccID)
                    ->whereYear('GLHD.DocuDate', $year)
                    ->whereMonth('GLHD.DocuDate', $month)
                    ->selectRaw('GLDT.AccID, EMAcc.AccName, SUM(GLDT.DrAmnt) AS total_dr, SUM(GLDT.CrAmnt) AS total_cr')
                    ->groupBy('GLDT.AccID', 'EMAcc.AccName')
                    ->orderByDesc('total_dr')
                    ->get();
                $summarySalary[$AccID] = [
                    'summaryAmnt' => $summaryAmnt,
                    'accountName' => $accField
                ];
            } catch (\Throwable $e) {
                logger()->error("Error in 7-day summary for GoodID {$AccID}: " . $e->getMessage());
            }
        }

        // คำนวณผลรวมทั้งหมดแบบรวดเร็ว
        $salaryTotalDr = collect($summarySalary)->sum(function ($item) {
            return $item['summaryAmnt']->sum('total_dr');
        });

        $salaryTotalCr = collect($summarySalary)->sum(function ($item) {
            return $item['summaryAmnt']->sum('total_cr');
        });



        $Benefits = GLDT::join('GLHD', 'GLDT.GLID', '=', 'GLHD.GLID')
            ->join('EMAcc', 'GLDT.AccID', '=', 'EMAcc.AccID')
            ->whereIn('GLDT.AccID', [4119, 4120, 4121, 4122, 4123, 4124, 4125, 4126, 4127, 4128])
            ->whereYear('GLHD.DocuDate', $year)
            ->whereMonth('GLHD.DocuDate', $month)
            ->selectRaw('GLDT.AccID, EMAcc.AccName, SUM(GLDT.DrAmnt) AS total_dr, SUM(GLDT.CrAmnt) AS total_cr')
            ->groupBy('GLDT.AccID', 'EMAcc.AccName')
            ->orderByDesc('total_dr')
            ->get();

        $summaryBenefitsDr = $Benefits->sum('total_dr');
        $summaryBenefitsCr = $Benefits->sum('total_cr');

        $sumSalaryBenefitsDr =  $salaryTotalDr + $summaryBenefitsDr;

         //-----------------จบ เงินเดือน + สวัสดิการ -----------------//

        return view('livewire.gl.report-gl-live', [
            'summaryRevenue' => $summaryRevenue,
            'summaryPalmPurchase' => $summaryPalmPurchase,
            'summarySalary' => $summarySalary,
            'revenueTotalCr' => $revenueTotalCr,
            'salaryTotalDr' => $salaryTotalDr,
            'summaryBenefitsDr' => $summaryBenefitsDr,
            'summaryBenefitsCr' => $summaryBenefitsCr,
            'sumSalaryBenefitsDr' => $sumSalaryBenefitsDr,
            'reportData' => $reportData
        ]);
    }
}
