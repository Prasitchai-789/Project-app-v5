<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\PRO\Production;
use App\Models\PRO\FFBCountProduction;
use Illuminate\Support\Facades\Log;

class ProductionReportService
{
    protected $date;
    protected $startDate;
    protected $endDate;
    protected $rangeType; // 'day', 'month', 'year', 'range'
    protected $isCustomRange = false;
    protected $productionData = [];
    protected $csData = [];

    public function __construct($date = null, $rangeType = 'month', $startDate = null, $endDate = null)
    {
        $this->setDateRange($date ?? Carbon::now()->subDay(), $rangeType, $startDate, $endDate);
    }

    public function setDateRange($date, $rangeType = 'month', $startDate = null, $endDate = null)
    {
        $this->rangeType = $rangeType;
        $date = Carbon::parse($date);

        if ($rangeType === 'range' && $startDate && $endDate) {
            $this->isCustomRange = true;
            $this->startDate = Carbon::parse($startDate)->startOfDay();
            $this->endDate = Carbon::parse($endDate)->endOfDay();
            $this->date = $this->startDate;
        } else {
            $this->isCustomRange = false;

            switch ($rangeType) {
                case 'day':
                    $this->startDate = $date->copy()->startOfDay();
                    $this->endDate = $date->copy()->endOfDay();
                    break;

                case 'month':
                    $this->startDate = $date->copy()->startOfMonth();
                    $this->endDate = $date->copy()->endOfMonth();
                    break;

                case 'year':
                    $this->startDate = $date->copy()->startOfYear();
                    $this->endDate = $date->copy()->endOfYear();
                    break;

                default:
                    $this->startDate = $date->copy()->startOfMonth();
                    $this->endDate = $date->copy()->endOfMonth();
                    break;
            }

            $this->date = $date;
        }

        $this->loadData();
        return $this;
    }

    protected function loadData()
    {
        $this->productionData = Production::whereBetween('Date', [$this->startDate, $this->endDate])
            ->orderBy('Date')
            ->get()
            ->keyBy(function ($item) {
                return Carbon::parse($item->Date)->format('Y-m-d');
            });

        $this->csData = FFBCountProduction::whereBetween('Date', [$this->startDate, $this->endDate])
            ->orderBy('Date')
            ->get()
            ->keyBy(function ($item) {
                return Carbon::parse($item->Date)->format('Y-m-d');
            });
    }

    public function getDailyReport($date = null)
    {
        $date = $date ? Carbon::parse($date) : $this->date;
        $dateStr = $date->format('Y-m-d');

        $production = $this->productionData[$dateStr] ?? null;
        $cs = $this->csData[$dateStr] ?? null;

        if (!$production) {
            return [
                'error' => 'No data found for selected date',
                'date' => $dateStr
            ];
        }

        return $this->formatDailyReport($production, $cs);
    }

    protected function formatDailyReport($production, $cs)
    {
        $avgPickup = is_numeric($production->AvgPickup) ? (float) $production->AvgPikup : 0;
        $tonShiftB = $production->FFBGoodQty - ($production->ShiftA * $avgPickup) - ($production->Shift3 * $avgPickup);
        $RamRemain2 = $production->FFBRemain - $this->calculateSumPickUpRemain($production);

        return [
            'date' => $production->Date,
            'ffb_purchase' => $this->formatNumber($production->FFBPurchase),
            'ffb_forward' => $this->formatNumber($production->FFBForward),
            'shift_a' => $this->formatShift($production->ShiftA),
            'shift_b' => $this->formatShift($production->ShiftB),
            'shift_3' => $this->formatShift($production->Shift3),
            'ffb_good_qty' => $this->formatFFBGoodQty($production->FFBGoodQty),
            'avg_pickup' => $this->formatNumber($avgPickup, 2),
            'ton_shift_a' => $this->formatTonShift($production->ShiftA * $avgPickup),
            'ton_shift_b' => $this->formatTonShift($tonShiftB),
            'ton_shift_3' => $this->formatTonShift($production->Shift3 * $avgPickup),
            'stuck_in' => $this->formatShift($production->StuckIn),
            'steam' => $this->formatShift($production->Steam),
            'raw_ffb' => $this->formatNumber($production->RawFFB),
            'ffb_remain' => $this->formatNumber($production->FFBRemain),
            'cs1' => $cs->CS1 ?? '-',
            'ton_cs1' => isset($cs->CS1) ? $this->formatNumber($cs->CS1 * 0.1689) : '-',
            'cs2' => $cs->CS2 ?? '-',
            'ton_cs2' => isset($cs->CS2) ? $this->formatNumber($cs->CS2 * 0.1689) : '-',
            'pickup_remain' => $production->PikupRemain,
            'ram_remain' => $production->RamRemain,
            'sum_pickup_remain' => $this->calculateSumPickUpRemain($production),
            'sum_shift_pickup' => $this->formatShift($this->sumShiftPickUp($production)),
            'ram_remain_2' => $this->formatNumber($RamRemain2),
            'total_ffb' => $this->formatNumber($production->TotalFFB ?? 0),
            'sum_ffb' => $this->formatNumber($this->sumFFB($production)),
            'sum_ffb_good_qty' => $this->formatNumber($this->sumFFBGoodQty($production)),
            'sum_ffb_remain' => $this->formatNumber($this->sumFFBRemain($production)),
            'sum_ram_remain' => $this->formatNumber($this->sumRamRemain($production)),
        ];
    }

    public function getRangeReport()
    {
        $results = [];
        $currentDate = $this->startDate->copy();

        while ($currentDate <= $this->endDate) {
            $dateStr = $currentDate->format('Y-m-d');
            if (isset($this->productionData[$dateStr])) {
                $results[$dateStr] = $this->formatDailyReport(
                    $this->productionData[$dateStr],
                    $this->csData[$dateStr] ?? null
                );
            }
            $currentDate->addDay();
        }

        return [
            'start_date' => $this->startDate->format('Y-m-d'),
            'end_date' => $this->endDate->format('Y-m-d'),
            'period_type' => $this->rangeType,
            'is_custom_range' => $this->isCustomRange,
            'data' => $results,
            'summary' => $this->calculateRangeSummary($results),
        ];
    }

    protected function calculateRangeSummary($dailyReports)
    {
        $summary = [
            'total_ffb_purchase' => 0,
            'total_ffb_forward' => 0,
            'total_ffb_good_qty' => 0,
            'total_ffb_remain' => 0,
            'total_ton_shift_a' => 0,
            'total_ton_shift_b' => 0,
            'total_ton_shift_3' => 0,
            'total_shift_a' => 0,
            'total_shift_b' => 0,
            'total_shift_3' => 0,
            'avgPickupMonth' => 0,
            'days_with_data' => 0
        ];

        foreach ($dailyReports as $report) {
            if (!isset($report['error'])) {
                $summary['days_with_data']++;
                $summary['total_ffb_purchase'] += $this->parseNumber($report['ffb_purchase']);
                $summary['total_ffb_forward'] += $this->parseNumber($report['ffb_forward']);
                $summary['total_ffb_good_qty'] += $this->parseNumber($report['ffb_good_qty']);
                $summary['total_ffb_remain'] += $this->parseNumber($report['ffb_remain']);
                $summary['total_ton_shift_a'] += $this->parseNumber($report['ton_shift_a']);
                $summary['total_ton_shift_b'] += $this->parseNumber($report['ton_shift_b']);
                $summary['total_ton_shift_3'] += $this->parseNumber($report['ton_shift_3']);
                $summary['total_shift_a'] += $this->parseNumber($report['shift_a']);
                $summary['total_shift_b'] += $this->parseNumber($report['shift_b']);
                $summary['total_shift_3'] += $this->parseNumber($report['shift_3']);
                $summary['total_shift_all'] =
                    (is_numeric($summary['total_shift_a'] ?? 0) ? $summary['total_shift_a'] : 0) +
                    (is_numeric($summary['total_shift_b'] ?? 0) ? $summary['total_shift_b'] : 0) +
                    (is_numeric($summary['total_shift_3'] ?? 0) ? $summary['total_shift_3'] : 0);

                // คำนวณค่าเฉลี่ย (ป้องกันหารด้วยศูนย์)
                if ($summary['total_shift_all'] > 0 && is_numeric($summary['total_ffb_good_qty'] ?? 0)) {
                    $summary['avgPickupMonth'] = $summary['total_ffb_good_qty'] / $summary['total_shift_all'];
                } else {
                    $summary['avgPickupMonth'] = 0; // ค่าเริ่มต้นหากมีข้อผิดพลาด
                }
            }
        }

        // Format the summary numbers
        foreach ($summary as $key => $value) {
            if (strpos($key, 'total_') === 0 && $key !== 'days_with_data') {
                $summary[$key] = $this->formatNumber($value);
            }
        }

        return $summary;
    }

    // Calculation methods (similar to your original methods but adapted for the service)
    protected function calculateSumPickUpRemain($production)
    {
        $stuckIn = is_numeric($production->StuckIn) ? $production->StuckIn : 0;
        $steam = is_numeric($production->Steam) ? $production->Steam : 0;
        $ffbForward = is_numeric($production->FFBForward) ? $production->FFBForward : 0;

        if ($production->FFBGoodQty > 0) {
            return ($stuckIn + $steam) * $this->avgPickUp($production);
        } else {
            return $ffbForward;
        }
    }

    protected function sumFFB($production)
    {
        $ffbPurchase = $this->parseNumber($production->FFBPurchase) ?? 0;
        $ffbForward = is_numeric($production->FFBForward) ? $this->parseNumber($production->FFBForward) : 0;

        return $ffbPurchase + $ffbForward;
    }

    protected function sumFFBGoodQty($production)
    {
        $shiftA = is_numeric($production->ShiftA) ? $production->ShiftA : 0;
        $shiftB = is_numeric($production->ShiftB) ? $production->ShiftB : 0;
        $shift3 = is_numeric($production->Shift3) ? $production->Shift3 : 0;
        $avgPickup = is_numeric($this->avgPickUp($production)) ? $this->avgPickUp($production) : 0;

        return ($shiftA + $shiftB + $shift3) * $avgPickup;
    }

    protected function avgPickUp($production)
    {
        $sumFFB = is_numeric($this->sumFFB($production)) ? $this->sumFFB($production) : 0;
        $sumShift = is_numeric($this->sumShift($production)) && $this->sumShift($production) > 0 ? $this->sumShift($production) : 1;

        return $sumFFB / $sumShift;
    }

    protected function sumShift($production)
    {
        $shiftA = is_numeric($production->ShiftA) ? $production->ShiftA : 0;
        $shiftB = is_numeric($production->ShiftB) ? $production->ShiftB : 0;
        $shift3 = is_numeric($production->Shift3) ? $production->Shift3 : 0;
        $pickupRemain = is_numeric($production->PickupRemain) ? $production->PickupRemain : 0;
        $ramRemain = is_numeric($production->RamRemain) ? $production->RamRemain : 0;

        return $shiftA + $shiftB + $shift3 + $pickupRemain + $ramRemain;
    }

    protected function sumShiftPickUp($production)
    {
        $shiftA = is_numeric($production->ShiftA) ? $production->ShiftA : 0;
        $shiftB = is_numeric($production->ShiftB) ? $production->ShiftB : 0;
        $shift3 = is_numeric($production->Shift3) ? $production->Shift3 : 0;

        return $shiftA + $shiftB + $shift3;
    }

    protected function sumRamRemain($production)
    {
        $ffbRemain = (float) ($this->sumFFBRemain($production) ?? 0);
        $pikUpRemain = (float) ($this->calculateSumPickUpRemain($production) ?? 0);

        return $ffbRemain - $pikUpRemain;
    }

    protected function sumFFBRemain($production)
    {
        return $this->sumFFB($production) - $this->sumFFBGoodQty($production);
    }

    // Helper methods for formatting
    protected function formatNumber($value, $decimals = 2)
    {
        return is_numeric($value) ? number_format($value, $decimals, '.', ',') : '-';
    }

    protected function parseNumber($formattedValue)
    {
        if ($formattedValue === '-') return 0;
        return (float) str_replace(',', '', $formattedValue);
    }

    protected function formatShift($value)
    {
        return is_numeric($value) && $value > 0 ? $value : '-';
    }

    protected function formatFFBGoodQty($value)
    {
        return ($value == 0) ? '-' : $this->formatNumber($value);
    }

    protected function formatTonShift($value)
    {
        return ($value > 0) ? $this->formatNumber($value) : '-';
    }
}
