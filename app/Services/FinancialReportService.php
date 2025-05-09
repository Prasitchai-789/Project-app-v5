<?php

namespace App\Services;

use App\Models\WIN\GLDT;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class FinancialReportService
{
    public function generateReport($year, $month = null, $startDate = null, $endDate = null)
    {
        // Determine if we're doing monthly or date range report
        $isDateRange = ($startDate && $endDate);

        // รายรับ
        $revenueData = $this->getAccountData(
            [
                4010 => 'น้ำมันปาล์ม',
                4012 => 'เมล็ดใน',
                4023 => 'กะลาปาล์ม (เพียว)',
                4025 => 'ทะลายปาล์ม',
                4026 => 'ใยปาล์ม',
                4027 => 'ขี้เค้ก',
            ],
            $year,
            $month,
            true,
            $startDate,
            $endDate
        );

        // รายจ่าย - ซื้อทะลายปาล์ม
        $purchaseData = $this->getAccountData(
            [4054 => 'ผลปาล์มทะลาย'],
            $year,
            $month,
            true,
            $startDate,
            $endDate
        );

        // เงินเดือน
        $salaryData = $this->getAccountData(
            [
                4067 => 'เงินเดือน - ฝ่ายผลิต',
                4116 => 'เงินเดือน - ฝ่ายสำนักงาน',
                4068 => 'ค่าล่วงเวลา-ฝ่ายผลิต',
                4118 => 'ค่าล่วงเวลา-ฝ่ายสำนักงาน',
                4069 => 'ค่าแรงเหมา',
                4070 => 'ค่าตำแหน่ง',
            ],
            $year,
            $month,
            true,
            $startDate,
            $endDate
        );

        // สวัสดิการ
        $benefitsData = $this->getAccountData(
            [
                4119 => 'ค่ารักษาพยาบาล',
                4120 => 'ค่าสวัสดิการพนักงาน',
                4121 => 'ค่าฝึกอบรมสัมมนาและสรรหา',
                4122 => 'เงินสมทบกองทุนเงินทดแทน',
                4123 => 'เงินสมทบกองทุนประกันสังคม',
                4124 => 'ค่าเบี้ยเลี้ยงพนักงาน',
                4125 => 'ค่าเช่า-บ้านพัก',
                4126 => 'ค่าเบี้ยขยันพนักงาน',
                4127 => 'ค่าเบี้ยเลี้ยง',
                4128 => 'ค่าใช่จ่ายประมาณการผลประโยชน์พนักงาน'
            ],
            $year,
            $month,
            true,
            $startDate,
            $endDate
        );

        // โรงงาน
        $factorySpareData = $this->getAccountData(
            [
                4071 => 'ซื้อวัสดุสิ้นเปลือง',
                4072 => 'ซื้ออะไหล่',
                4081 => 'ค่าวัสดุอุปกรณ์โรงงาน',
                4082 => 'ค่าใช้จ่ายเบ็ดเตล็ดโรงงาน',
                3192 => 'เครื่องจักร',
                3193 => 'เครื่องมือเครื่องใช้โรงงาน',
                4083 => 'ค่าใช้จ่ายในการผลิตอื่น ๆ',
            ],
            $year,
            $month,
            true,
            $startDate,
            $endDate
        );

        $factoryMAData = $this->getAccountData(
            [
                4088 => 'ค่าอะไหล่ซ่อมแซมเครื่องจักร',
                4089 => 'ค่าซ่อมแซมบำรุงรักษา - เครื่องจักร',
                4090 => 'ค่าอะไหล่ซ่อมแซมเครื่องมือเครื่องใช้',
                4092 => 'ค่าซ่อมแซมบำรุงรักษาโรงงาน',
                4171 => 'ค่าใช้จ่ายในการตกแต่ง-บำรุงโรงงาน',
            ],
            $year,
            $month,
            true,
            $startDate,
            $endDate
        );

        $factoryElectricityData = $this->getAccountData(
            [
                4093 => 'ค่าไฟฟ้า - โรงงาน',
            ],
            $year,
            $month,
            false,
            $startDate,
            $endDate
        );

        $factoryFuelData = $this->getAccountData(
            [
                4095 => 'ค่าน้ำมันเชื้อเพลิง',
            ],
            $year,
            $month,
            false,
            $startDate,
            $endDate
        );

        $factoryLPGData = $this->getAccountData(
            [
                4096 => 'ค่าแก๊สหุงต้ม-โรงงาน',
            ],
            $year,
            $month,
            false,
            $startDate,
            $endDate
        );
        $projectData = $this->getAccountData(
            [
                3211 => 'งานระหว่างก่อสร้าง',
            ],
            $year,
            $month,
            false,
            $startDate,
            $endDate
        );

        $officeData = $this->getAccountData(
            [
                4162 => 'ค่าใช้จ่ายสำนักงาน',
                4161 => 'ค่าใช้จ่ายเบ็ดเตล็ด',
                4144 => 'ค่าเครื่องเขียนแบบพิมพ์',
                4152 => 'ค่าเช่า-เครื่องถ่ายเอกสาร',
                4158 => 'ค่าบริการบำรุงรักษาระบบ',
                4073 => 'ซื้อ อุปกรณ์สำนักงาน',
                3197 => 'โปรแกรมคอมพิวเตอร์',
                4129 => 'ค่าใช้จ่ายสำนักงาน',
                4111 => 'ค่าโฆษณา',

            ],
            $year,
            $month,
            true,
            $startDate,
            $endDate
        );

        $officeMAData = $this->getAccountData(
            [
                4164 => 'ค่าอะไหล่ซ่อมแซมบำรุงรักษาสำนักงาน',
                4165 => 'ค่าซ่อมแซมบำรุงรักษาสำนักงาน',
                4166 => 'ค่าซ่อมแซมบำรุงรักษาบ้านพักผู้บริหาร',
                4167 => 'ค่าซ่อมแซมบำรุงรักษาอุปกรณ์สำนักงาน',
                4168 => 'ค่าซ่อมแซมบำรุงรักษาเฟอร์นิเจอร์และเครื่องตกแต่ง',
                4169 => 'ค่าซ่อมแซมและบำรุงรักษาเครื่องใช้สำนักงาน',
                4099 => 'ค่าปรับปรุงภูมิทัศน์',
                3194 => 'อุปกรณ์สำนักงาน',
                3195 => 'เฟอร์นิเจอร์และเครื่องตกแต่ง',
            ],
            $year,
            $month,
            true,
            $startDate,
            $endDate
        );

        $officeElectricityData = $this->getAccountData(
            [
                4130 => 'ค่าไฟฟ้า - สำนักงาน',
            ],
            $year,
            $month,
            false,
            $startDate,
            $endDate
        );

        $officePhoneData = $this->getAccountData(
            [
                4131 => 'ค่าโทรศัพท์',
            ],
            $year,
            $month,
            false,
            $startDate,
            $endDate
        );
        $transportData = $this->getAccountData(
            [
                4087 => 'ค่าขนส่งสินค้า',
            ],
            $year,
            $month,
            false,
            $startDate,
            $endDate
        );

        $officeEntertainmentData = $this->getAccountData(
            [
                4134 => 'ค่ารับรอง',
                4097 => 'ค่ารับรองลูกค้าปาล์ม',
                4098 => 'ค่าใช้จ่ายส่งเสริมเกษตรกรผู้ปลูกปาล์ม',
            ],
            $year,
            $month,
            true,
            $startDate,
            $endDate
        );

        $TravelData = $this->getAccountData(
            [
                4135 => 'ค่าอาหารและเครื่องดื่ม',
                4136 => 'ค่าที่พัก',
                4137 => 'ค่าน้ำมันและแก๊สรถยนต์',
                4138 => 'ค่าทางด่วน',
                4139 => 'ค่าใช้จ่ายในการเดินทาง',
                4140 => 'ค่าใช้จ่ายในการเดินทาง - โดยเครื่องบิน',
            ],
            $year,
            $month,
            true,
            $startDate,
            $endDate
        );

        $CSRData = $this->getAccountData(
            [
                4160 => 'ค่าบริจาคการกุศล',
            ],
            $year,
            $month,
            false,
            $startDate,
            $endDate
        );

        $insuranceData = $this->getAccountData(
            [
                4077 => 'ค่าเบี้ยประกันภัยสินค้า',
                4183 => 'ค่าเบี้ยประกันภัย - อาคารโรงงาน',
                4185 => 'ค่าเบี้ยประกันภัย - บอยเลอร์',
            ],
            $year,
            $month,
            true,
            $startDate,
            $endDate
        );

        $carData = $this->getAccountData(
            [
                4170 => 'ค่าซ่อมแซมบำรุงรักษารถยนต์',
                4189 => 'ค่าภาษียานพาหนะ',
                4184 => 'ค่าเบี้ยประกันภัย - ยานพาหนะ',
            ],
            $year,
            $month,
            true,
            $startDate,
            $endDate
        );

        $interestData = $this->getAccountData(
            [
                4197 => 'ดอกเบี้ยจ่าย',
            ],
            $year,
            $month,
            false,
            $startDate,
            $endDate
        );

        $chargeData = $this->getAccountData(
            [
                4148 => 'ค่าบริการ',
                4151 => 'ค่าเช่า',
                4142 => 'ค่าไปรษณีย์',
                4143 => 'ค่าอากรสแตมป์',
                4147 => 'ค่าของขวัญของรางวัล',
                4149 => 'ค่าจ้างทำของ',
                4154 => 'ค่าบริการตรวจรับรองมาตรฐาน',
                4155 => 'ค่าบริการจัดทำบัญชี',
                4156 => 'ค่าตรวจสอบบัญชี',
                4157 => 'ค่าที่ปรึกษาทางวิชาชีพ',
                4159 => 'ค่าบริการรักษาความปลอดภัย',
                4186 => 'ค่าภาษีและค่าธรรมเนียม',
                4187 => 'ค่าภาษีโรงเรือน',
                4188 => 'ค่าภาษีป้าย',
                4190 => 'ค่าธรรมเนียมอุตสาหกรรม',
                4192 => 'ค่าธรรมเนียมธนาคาร',
                4193 => 'ค่าธรรมเนียมวิชาชีพ',
                4194 => 'ค่าธรรมเนียมอื่น ๆ',
                4195 => 'ค่าภาษีบำรุงท้องที่',
                3084 => 'ค่าธรรมเนียมธนาคาร',
            ],
            $year,
            $month,
            true,
            $startDate,
            $endDate
        );

        $otherData = $this->getAccountData(
            [

                4109 => 'ค่านายหน้า',
            ],
            $year,
            $month,
            true,
            $startDate,
            $endDate
        );

        // Prepare report period information
        $reportPeriod = $isDateRange
            ? Carbon::parse($startDate)->format('Y-m-d') . ' to ' . Carbon::parse($endDate)->format('Y-m-d')
            : Carbon::create($year, $month)->format('F Y');

        return [
            'report_period' => $reportPeriod,
            'is_date_range' => $isDateRange,
            'revenue' => $revenueData,
            'purchase' => $purchaseData,
            'salary' => $salaryData,
            'benefits' => $benefitsData,
            'factorySpare' => $factorySpareData,
            'factoryMA' => $factoryMAData,
            'factoryElectricity' => $factoryElectricityData,
            'factoryFuel' => $factoryFuelData,
            'factoryLPG' => $factoryLPGData,
            'project' => $projectData,
            'office' => $officeData,
            'officeMA' => $officeMAData,
            'officeElectricity' => $officeElectricityData,
            'officePhone' => $officePhoneData,
            'transport' => $transportData,
            'officeEntertainment' => $officeEntertainmentData,
            'Travel' => $TravelData,
            'CSR' => $CSRData,
            'insurance' => $insuranceData,
            'car' => $carData,
            'interest' => $interestData,
            'charge' => $chargeData,
            'other' => $otherData,

            'sumFactoryDr' =>
            $factorySpareData['total_dr']
            + $factoryMAData['total_dr']
            + $factoryElectricityData['total_dr']
            + $factoryFuelData['total_dr']
            + $factoryLPGData['total_dr']
            ,

            'sumFactoryCr' =>
            $factorySpareData['total_cr']
            + $factoryMAData['total_cr']
            + $factoryElectricityData['total_cr']
            + $factoryFuelData['total_cr']
            + $factoryLPGData['total_cr']
            ,

            'sumOfficeDr' =>
            $officeData['total_dr']
            + $officeMAData['total_dr']
            + $officeElectricityData['total_dr']
            + $officePhoneData['total_dr']
            + $officeEntertainmentData['total_dr']
            ,

            'sumOfficeCr' =>
            $officeData['total_cr']
            + $officeMAData['total_cr']
            + $officeElectricityData['total_cr']
            + $officePhoneData['total_cr']
            + $officeEntertainmentData['total_cr']
            ,

            'sumInterestDr' =>
            $interestData['total_dr']
            + $chargeData['total_dr']
            ,

            'sumInterestCr' =>
            $interestData['total_cr']
            + $chargeData['total_cr']
            ,

            'sumOtherDr' =>
            $transportData['total_dr']
            + $otherData['total_dr']
            + $projectData['total_dr']
            ,

            'sumOtherCr' =>
            $transportData['total_cr']
            + $otherData['total_cr']
            + $projectData['total_cr']
            ,
            'totalDr' =>
            $salaryData['total_dr']
            + $benefitsData['total_dr']
            + $factorySpareData['total_dr']
            + $factoryMAData['total_dr']
            + $factoryElectricityData['total_dr']
            + $factoryFuelData['total_dr']
            + $factoryLPGData['total_dr']
            + $projectData['total_dr']
            + $officeData['total_dr']
            + $officeMAData['total_dr']
            + $officeElectricityData['total_dr']
            + $officePhoneData['total_dr']
            + $officeEntertainmentData['total_dr']
            + $transportData['total_dr']
            + $TravelData['total_dr']
            + $CSRData['total_dr']
            + $insuranceData['total_dr']
            + $carData['total_dr']
            + $interestData['total_dr']
            + $chargeData['total_dr']
            + $otherData['total_dr']
            ,
            'totalCr' =>
            $salaryData['total_cr']
            + $benefitsData['total_cr']
            + $factorySpareData['total_cr']
            + $factoryMAData['total_cr']
            + $factoryElectricityData['total_cr']
            + $factoryFuelData['total_cr']
            + $factoryLPGData['total_cr']
            + $projectData['total_cr']
            + $officeData['total_cr']
            + $officeMAData['total_cr']
            + $officeElectricityData['total_cr']
            + $officePhoneData['total_cr']
            + $officeEntertainmentData['total_cr']
            + $transportData['total_cr']
            + $TravelData['total_cr']
            + $CSRData['total_cr']
            + $insuranceData['total_cr']
            + $carData['total_cr']
            + $interestData['total_cr']
            + $chargeData['total_cr']
            + $otherData['total_cr']
            ,

            'totalExpensesDr' =>
            $salaryData['total_dr']
            + $benefitsData['total_dr']
            + $factorySpareData['total_dr']
            + $factoryMAData['total_dr']
            + $factoryElectricityData['total_dr']
            + $factoryFuelData['total_dr']
            + $factoryLPGData['total_dr']
            + $projectData['total_dr']
            + $officeData['total_dr']
            + $officeMAData['total_dr']
            + $officeElectricityData['total_dr']
            + $officePhoneData['total_dr']
            + $officeEntertainmentData['total_dr']
            + $transportData['total_dr']
            + $TravelData['total_dr']
            + $CSRData['total_dr']
            + $insuranceData['total_dr']
            + $carData['total_dr']
            + $interestData['total_dr']
            + $chargeData['total_dr']
            + $otherData['total_dr']
            + $purchaseData['total_dr']
            ,
            'totalExpensesCr' =>
            $salaryData['total_cr']
            + $benefitsData['total_cr']
            + $factorySpareData['total_cr']
            + $factoryMAData['total_cr']
            + $factoryElectricityData['total_cr']
            + $factoryFuelData['total_cr']
            + $factoryLPGData['total_cr']
            + $projectData['total_cr']
            + $officeData['total_cr']
            + $officeMAData['total_cr']
            + $officeElectricityData['total_cr']
            + $officePhoneData['total_cr']
            + $officeEntertainmentData['total_cr']
            + $transportData['total_cr']
            + $TravelData['total_cr']
            + $CSRData['total_cr']
            + $insuranceData['total_cr']
            + $carData['total_cr']
            + $interestData['total_cr']
            + $chargeData['total_cr']
            + $otherData['total_cr']
            + $purchaseData['total_cr']
            ,
        ];
    }

    private function getAccountData($accIDMap, $year, $month, $useWhereIn = false, $startDate = null, $endDate = null)
    {
        $results = [];
        $totalDr = 0;
        $totalCr = 0;

        if ($useWhereIn) {
            $accIDs = array_keys($accIDMap);
            $query = $this->buildQuery($accIDs, $year, $month, true, $startDate, $endDate);
            $summaryAmnt = $query->get();

            foreach ($summaryAmnt as $item) {
                $accID = $item->AccID;
                $results[$accID] = [
                    'summaryAmnt' => collect([$item]),
                    'accountName' => $accIDMap[$accID] ?? $item->AccName,
                ];
                $totalDr += $item->total_dr;
                $totalCr += $item->total_cr;
            }
        } else {
            foreach ($accIDMap as $AccID => $accField) {
                try {
                    $query = $this->buildQuery($AccID, $year, $month, false, $startDate, $endDate);
                    $summaryAmnt = $query->get();

                    $results[$AccID] = [
                        'summaryAmnt' => $summaryAmnt,
                        'accountName' => $accField,
                    ];

                    $totalDr += $summaryAmnt->sum('total_dr');
                    $totalCr += $summaryAmnt->sum('total_cr');
                } catch (\Throwable $e) {
                    Log::error("Error in summary for AccID {$AccID}: " . $e->getMessage());
                }
            }
        }

        return [
            'data' => $results,
            'total_dr' => $totalDr,
            'total_cr' => $totalCr,
            'net_total' => $totalDr - $totalCr,
        ];
    }

    private function buildQuery($accID, $year, $month, $isWhereIn = false, $startDate = null, $endDate = null)
    {
        $query = GLDT::join('GLHD', 'GLDT.GLID', '=', 'GLHD.GLID')
            ->join('EMAcc', 'GLDT.AccID', '=', 'EMAcc.AccID')
            ->selectRaw('GLDT.AccID, EMAcc.AccName, SUM(GLDT.DrAmnt) AS total_dr, SUM(GLDT.CrAmnt) AS total_cr')
            ->groupBy('GLDT.AccID', 'EMAcc.AccName')
            ->orderByDesc('total_dr');

        if ($startDate && $endDate) {
            // Date range query
            $query->whereBetween('GLHD.DocuDate', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        } else {
            // Monthly query
            $query->whereYear('GLHD.DocuDate', $year);
            if ($month) {
                $query->whereMonth('GLHD.DocuDate', $month);
            }
        }

        if ($isWhereIn) {
            $query->whereIn('GLDT.AccID', $accID);
        } else {
            $query->where('GLDT.AccID', $accID);
        }

        return $query;
    }
}
