<?php

namespace App\Livewire\PRO;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\PRO\Production;
use App\Models\PRO\FFBCountProduction;
use App\Services\ProductionReportService;

class ReportProLive extends Component
{
    public $Date;
    public $FFBPurchase;
    public $FFBForward;
    public $ShiftA;
    public $ShiftB;
    public $Shift3;
    public $PickupRemain;
    public $RamRemain;
    public $TotalFFB;
    public $AvgPickup;
    public $avgPickUp;
    public $FFBGoodQty;
    public $StuckIn;
    public $Steam;
    public $PickupRemain2;
    public $RamRemain2;
    public $RawFFB;
    public $FFBRemain;
    public $CS1;
    public $CS2;
    public $tonCS1;
    public $tonCS2;
    public $sumPickUpRemain;
    public $sumShiftPickUp;
    public $tonShiftA;
    public $tonShiftB;
    public $tonShift3;
    public $selectedDate;
    public $totalFFBGoodQty;
    public $totalShift_a;
    public $totalShift_b;
    public $totalShift_3;
    public $totalShiftAll;
    public $percentage;
    public $maxValue;
    public $avgPickupMonth;
    public function sumPickUpRemain()
    {
        $stuckIn = is_numeric($this->StuckIn) ? $this->StuckIn : 0;
        $steam = is_numeric($this->Steam) ? $this->Steam : 0;
        $ffbForward = is_numeric($this->FFBForward) ? $this->FFBForward : 0;

        if ($this->FFBGoodQty > 0) {
            $sumPickUpRemain = ($stuckIn + $steam) * $this->avgPickUp();
        } else {
            $sumPickUpRemain = $ffbForward;
        }

        return $sumPickUpRemain;
    }
    public function sumFFBRemain()
    {
        $this->FFBRemain = number_format($this->sumFFB() - $this->sumFFBGoodQty(), 2, '.', ',');
        return $this->FFBRemain;
    }
    public function sumFFB()
    {
        $ffbPurchase =  (float) str_replace(',', '', $this->FFBPurchase) ?? 0;
        $ffbForward = is_numeric($this->FFBForward) ? (float) str_replace(',', '', $this->FFBForward) : 0;


        return $ffbPurchase + $ffbForward;
    }
    public function sumFFBGoodQty()
    {
        $shiftA = is_numeric($this->ShiftA) ? $this->ShiftA : 0;
        $shiftB = is_numeric($this->ShiftB) ? $this->ShiftB : 0;
        $shift3 = is_numeric($this->Shift3) ? $this->Shift3 : 0;
        $avgPickup = is_numeric($this->avgPickUp()) ? $this->avgPickUp() : 0;

        $this->FFBGoodQty = number_format(($shiftA + $shiftB + $shift3) * $avgPickup, 2, '.', ',');
        $FFBGoodQty = (float) ($shiftA + $shiftB + $shift3) * $avgPickup;

        return $FFBGoodQty;
    }
    public function avgPickUp()
    {
        $sumFFB = is_numeric($this->sumFFB()) ? $this->sumFFB() : 0;
        $sumShift = is_numeric($this->sumShift()) && $this->sumShift() > 0 ? $this->sumShift() : 1;

        $AvgPickup = $sumFFB / $sumShift;
        return $AvgPickup;
    }
    public function sumShift()
    {
        $shiftA = is_numeric($this->ShiftA) ? $this->ShiftA : 0;
        $shiftB = is_numeric($this->ShiftB) ? $this->ShiftB : 0;
        $shift3 = is_numeric($this->Shift3) ? $this->Shift3 : 0;
        $pickupRemain = is_numeric($this->PickupRemain) ? $this->PickupRemain : 0;
        $ramRemain = is_numeric($this->RamRemain) ? $this->RamRemain : 0;

        $sumPickUp = $shiftA + $shiftB + $shift3 + $pickupRemain + $ramRemain;

        return $sumPickUp;
    }
    public function sumShiftPickUp()
    {
        $shiftA = is_numeric($this->ShiftA) ? $this->ShiftA : 0;
        $shiftB = is_numeric($this->ShiftB) ? $this->ShiftB : 0;
        $shift3 = is_numeric($this->Shift3) ? $this->Shift3 : 0;

        $sumShiftPickUp = $shiftA + $shiftB + $shift3;

        return $sumShiftPickUp;
    }
    public function sumRamRemain()
    {
        $ffbRemain = (float) ($this->sumFFBRemain() ?? 0);
        $pickUpRemain = (float) ($this->sumPickUpRemain() ?? 0);

        return number_format($ffbRemain - $pickUpRemain, 2, '.', ',');
    }
    public function mount()
    {
        $this->Date = Carbon::now()->subDays(1)->format('Y-m-d');
        $this->selectedDate = Carbon::now()->subDays(1)->format('Y-m-d');
    }
    public function changeDate()
    {
        $this->Date = $this->selectedDate;
    }
    public function render()
    {
        // Daily report
        $service = new ProductionReportService('2025-05-01');
        $dailyReport = $service->getDailyReport();

        // Monthly report
        $service = new ProductionReportService('2025-05-01', 'month');
        $monthlyReport = $service->getRangeReport();


        // Custom date range
        $service = new ProductionReportService(null, 'range', '2025-01-01', $this->Date);
        $rangeReport = $service->getRangeReport();

        // Custom date range max value
        $serviceMax = new ProductionReportService(null, 'range', '2023-10-01', $this->Date);
        $rangeReportMax = $serviceMax->getRangeReport();
        $this->maxValue = collect($rangeReportMax['data'])
            ->map(function ($item) {
                // แปลงสตริงที่มี comma เป็น float
                return floatval(str_replace(',', '', $item['ffb_good_qty']));
            })
            ->max();
        // Change date range after instantiation
        $service->setDateRange($this->Date, 'month');
        $newReport = $service->getRangeReport();

        $chartData = [
            'labels' => [],    // เก็บวันที่ (สำหรับแกน X)
            'values' => []     // เก็บค่า ffb_good_qty (สำหรับแกน Y)
        ];

        foreach ($newReport['data'] as $date => $entry) {
            $chartData['labels'][] = $date;

            // แปลง String "1,030.48" => Float 1030.48
            $value = str_replace(',', '', $entry['ffb_good_qty'] ?? '0');
            $chartData['values'][] = (float)$value;
        }

        $production = Production::whereDate('Date', Carbon::parse($this->Date)->format('Y-m-d'))->first();
        $cs = FFBCountProduction::whereDate('Date', Carbon::parse($this->Date)->format('Y-m-d'))->first();

        if ($this->selectedDate > Carbon::now()->subDays(1)) {
            $this->dispatch(
                'alertwarning',
                position: 'center',
                icon: 'warning',
                title: 'ไม่พบข้อมูลในวันที่ดังกล่าว',
                showConfirmButton: false,
                timer: 1800,
            );
            return view('livewire.pro.report-pro-live');
        }


        if ($production) {
            $this->FFBPurchase = number_format($production->FFBPurchase, 2, '.', ',');
            $this->FFBForward = number_format($production->FFBForward, 2, '.', ',');
            $this->ShiftA = $production->ShiftA   > 0 ? $production->ShiftA : '-';
            $this->ShiftB = $production->ShiftB > 0 ? $production->ShiftB : '-';
            $this->Shift3 = $production->Shift3 > 0 ? $production->Shift3 : '-';

            $this->FFBGoodQty = ($production->FFBGoodQty == 0) ? '-' : number_format($production->FFBGoodQty, 2, '.', ',');




            $avgPickup = is_numeric($production->AvgPickup) ? (float) $production->AvgPickup : 0;

            $this->avgPickUp = number_format($avgPickup, 2);

            $this->tonShiftA = ($production->ShiftA > 0) ? number_format($production->ShiftA * $avgPickup, 2) : '-';
            $this->tonShift3 = ($production->Shift3 > 0) ? number_format($production->Shift3 * $avgPickup, 2) : '-';

            $tonShiftB = $production->FFBGoodQty - ($production->ShiftA * $avgPickup) - ($production->Shift3 * $avgPickup);
            $this->tonShiftB = ($tonShiftB > 0) ? number_format($tonShiftB, 2) : '-';

            $this->StuckIn = $production->StuckIn > 0 ? $production->StuckIn : '-';
            $this->Steam = $production->Steam > 0 ? $production->Steam : '-';
            $this->RawFFB = $production->RawFFB > 0 ? number_format($production->RawFFB, 2) : '-';
            $this->FFBRemain = number_format($production->FFBRemain, 2, '.', ',');

            $this->CS1 = optional($cs)->CS1 ?? '-';
            $this->tonCS1 = is_numeric(optional($cs)->CS1) ? number_format(optional($cs)->CS1 * 0.1689, 2) : '-';
            $this->CS2 = optional($cs)->CS2 ?? '-';
            $this->tonCS2 = is_numeric(optional($cs)->CS2) ? number_format(optional($cs)->CS2 * 0.1689, 2) : '-';

            $this->PickupRemain = $production->PickupRemain;
            $this->RamRemain = $production->RamRemain;
            if ($this->StuckIn == '-' && $this->Steam == '-') {
                $this->sumPickUpRemain = 0;
            } else {
                $this->sumPickUpRemain = $this->sumPickUpRemain();
            }
            $this->sumShiftPickUp = $this->sumShiftPickUp() > 0 ? $this->sumShiftPickUp() : '-';

            $RamRemain2 = $production->FFBRemain - $this->sumPickUpRemain;
            $this->RamRemain2 = ($RamRemain2 > 0) ? number_format($RamRemain2, 2) : '-';

            $this->TotalFFB = number_format($production->TotalFFB ?? 0, 2, '.', ',');
            $this->totalFFBGoodQty = ($newReport['summary']['total_ffb_good_qty']);
            $this->totalShift_a = ($newReport['summary']['total_shift_a']);
            $this->totalShift_b = ($newReport['summary']['total_shift_b']);
            $this->totalShift_3 = ($newReport['summary']['total_shift_3']);
            $this->totalShiftAll = floatval(str_replace(',', '',($newReport['summary']['total_shift_all'])));
            $this->avgPickupMonth = ($newReport['summary']['avgPickupMonth']);
        } else {
            $this->tonShiftA = '';
            $this->tonShift3 = '';
            $this->tonShiftB = '';
            $this->FFBGoodQty = '';
        }

        $strFFBGoodQty = floatval(str_replace(',', '', $this->FFBGoodQty));
        $this->percentage = $this->maxValue != 0 ? round(($strFFBGoodQty / $this->maxValue) * 100, 2) : 0;
        return view('livewire.pro.report-pro-live', [
            'chartData' => $chartData['values']
        ]);
    }
}
