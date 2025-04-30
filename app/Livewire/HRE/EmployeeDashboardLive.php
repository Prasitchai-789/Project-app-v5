<?php

namespace App\Livewire\HRE;

use Livewire\Component;
use App\Models\HRE\Employee;
use Illuminate\Support\Facades\DB;

class EmployeeDashboardLive extends Component
{
    public function render()
    {
        $ispSummary = Employee::where('Status', '1')
            ->where('Company', 'ISP')
            ->count();
        $eduSummary = Employee::selectRaw('EduID, COUNT(*) as total')
            ->where('Status', '=', '1')
            ->where('Company', '=', 'ISP')
            ->whereIn('EduID', [
                1000,
                1001,
                1002,
                1003,
                1004,
                1005,
                1006,
                1007,
                1008
            ])
            ->groupBy('EduID')
            ->orderBy('EduID')
            ->get();

        $eduLabels = [
            1000 => 'ปริญญาเอก',
            1001 => 'ปริญญาโท',
            1002 => 'ปริญญาตรี',
            1003 => 'ปวส.',
            1004 => 'ปวช.',
            1005 => 'มัธยมศึกษาตอนปลาย',
            1006 => 'มัธยมศึกษาตอนต้น',
            1007 => 'ประถมศึกษา',
            1008 => 'ต่ำกว่าประถม', // เพิ่มเติมถ้าคุณใช้ 1008 จริง
        ];

        $categories = [];
        $data = [];

        foreach ($eduLabels as $eduID => $label) {
            $categories[] = $label;
            $data[] = $eduSummary->where('EduID', $eduID)->first()->total ?? 0;
        }

        $manSummary = Employee::where('Status', '1')
            ->where('Company', 'ISP')
            ->whereIn('EmpTitle', [1000])
            ->count();

        $womanSummary = Employee::where('Status', '1')
            ->where('Company', 'ISP')
            ->whereIn('EmpTitle', [1001, 1002])
            ->count();

        $dataUser = [
            $manSummary,
            $womanSummary,
        ];

        $deptSummary = Employee::selectRaw('DeptID, COUNT(*) as total')
            ->where('Status', '=', '1')
            ->where('Company', '=', 'ISP')
            ->whereIn('DeptID', [
                1010,
                1000,
                1001,
                1002,
                1003,
                1004,
                1005,
                1006,
                1007,
                1009,
                1012,
            ])
            ->groupBy('DeptID')
            ->orderBy('DeptID')
            ->get();

        $deptLabels = [
            1010 => 'บริหาร',
            1000 => 'ทรัพยากรบุคคล',
            1001 => 'บัญชีและการเงิน',
            1002 => 'จัดซื้อปาล์ม',
            1003 => 'ขายและการตลาด',
            1004 => 'จัดซื้อและพัสดุคงคลัง',
            1005 => 'ควบคุมคุณภาพ',
            1006 => 'ผลิตและวิศวกรรม',
            1007 => 'รักษาความปลอดภัย',
            1009 => 'แผนพัฒนาคุณภาพ',
            1012 => 'เทคโนโลยีสารสนเทศ',
        ];

        $categoriesDept = [];
        $dataDept = [];

        foreach ($deptLabels as $deptID => $label) {
            $categoriesDept[] = $label;
            $dataDept[] = $deptSummary->where('DeptID', $deptID)->first()->total ?? 0;
        }

        $ageSummary = Employee::selectRaw("
        FLOOR(DATEDIFF(DAY, BirthDay, GETDATE()) / 365.25) AS age,
        COUNT(*) as total")
            ->where('Status', '1')
            ->where('Company', 'ISP')
            ->groupBy(DB::raw("FLOOR(DATEDIFF(DAY, BirthDay, GETDATE()) / 365.25)"))
            ->get();


        $ageRanges = [
            'ต่ำกว่า 20' => [0, 19],
            '20-29' => [20, 29],
            '30-39' => [30, 39],
            '40-49' => [40, 49],
            '50-59' => [50, 59],
            '60 ขึ้นไป' => [60, 150],
        ];

        $ageChartCategories = array_keys($ageRanges);
        $ageChartData = array_fill_keys($ageChartCategories, 0);

        foreach ($ageSummary as $row) {
            foreach ($ageRanges as $label => $range) {
                if ($row->age >= $range[0] && $row->age <= $range[1]) {
                    $ageChartData[$label] += $row->total;
                    break;
                }
            }
        }
        
        return view('livewire.hre.employee-dashboard-live', [
            'averagePrices' => $eduSummary,
            'categories' => $categories,
            'data' => $data,
            'categoriesDept' => $categoriesDept,
            'dataDept' => $dataDept,
            'dataUser' => $dataUser,
            'ispSummary' => $ispSummary,
            'manSummary' => $manSummary,
            'womanSummary' => $womanSummary,
            'ageChartCategories' => $ageChartCategories,
            'ageChartData' => array_values($ageChartData),
        ]);
    }
}
