<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\MAR\SalesPlan;
use App\Models\Dashboard\StockRecord;
use App\Models\PRO\Production;
use Illuminate\Support\Facades\Log;

class ProductionSaleReportService
{
    protected $selectedDate;
    protected $startDate;
    protected $endDate;
    protected $stockToday;
    protected $stockYesterday;
    protected $timeRangeType; // 'day', 'range', 'month', 'year'
    protected $isCustomRange = false;

    public function __construct($date = null, $rangeType = 'month', $startDate = null, $endDate = null)
    {
        $this->setDateRange($date ?? now(), $rangeType, $startDate, $endDate);
    }

    public function setDateRange($date, $rangeType = 'month', $startDate = null, $endDate = null)
    {
        $this->timeRangeType = $rangeType;
        $date = Carbon::parse($date);

        if ($rangeType === 'range' && $startDate && $endDate) {
            $this->isCustomRange = true;
            $this->startDate = Carbon::parse($startDate)->startOfDay();
            $this->endDate = Carbon::parse($endDate)->endOfDay();
            $this->selectedDate = $this->startDate->format('Y-m-d') . ' to ' . $this->endDate->format('Y-m-d');

            // For stock calculations in date range, we use the end date
            $this->stockToday = $this->endDate;
            $this->stockYesterday = Carbon::parse($startDate)->subDay()->endOfDay();
        } else {
            $this->isCustomRange = false;

            switch ($rangeType) {
                case 'day':
                    $this->selectedDate = $date->format('Y-m-d');
                    $this->startDate = $date->startOfDay();
                    $this->endDate = $date->endOfDay();
                    $this->stockToday = $date;
                    $this->stockYesterday = $date->copy()->subDay();
                    break;

                case 'month':
                    $this->selectedDate = $date->format('Y-m-d');
                    $this->startDate = $date->copy()->startOfMonth();
                    $this->endDate = $date->copy()->endOfMonth();
                    $this->stockToday = $this->endDate;
                    $this->stockYesterday = $date->copy()->subMonth()->endOfMonth();
                    break;

                case 'year':
                    $this->selectedDate = $date->format('Y-m-d');
                    $this->startDate = $date->copy()->startOfYear();
                    $this->endDate = $date->copy()->endOfYear();
                    $this->stockToday = $this->endDate;
                    $this->stockYesterday = $date->copy()->subYear()->endOfYear();
                    break;
            }
        }

        return $this;
    }

    public function getDailyProductionData($goodID, $stockField, $startDate = null, $endDate = null)
    {
        if ($startDate && $endDate) {
            $this->setDateRange(null, 'range', $startDate, $endDate);
        }

        $results = [];
        $currentDate = Carbon::parse($this->startDate);
        $endDate = Carbon::parse($this->endDate);

        while ($currentDate <= $endDate) {
            $dailyService = new self($currentDate, 'day');
            $dailyData = $dailyService->calculateProductionData($goodID, $stockField);
            $results[$currentDate->format('Y-m-d')] = $dailyData;
            $currentDate->addDay();
        }

        return $results;
    }

    public function getProductionSummary(array $goodMap)
    {
        $productionSummary = [];

        foreach ($goodMap as $goodID => $stockField) {
            try {
                $productionData = $this->calculateProductionData($goodID, $stockField);
                $productionSummary[$goodID] = $productionData;
            } catch (\Throwable $e) {
                Log::error("Error in production summary for GoodID {$goodID}: " . $e->getMessage());
                $productionSummary[$goodID] = $this->getDefaultProductionData($goodID);
            }
        }

        return [
            'data' => $productionSummary,
            'time_range' => $this->getTimeRangeLabel(),
            'start_date' => $this->startDate->format('Y-m-d'),
            'end_date' => $this->endDate->format('Y-m-d'),
            'range_type' => $this->timeRangeType,
            'is_custom_range' => $this->isCustomRange
        ];
    }

    protected function calculateProductionData($goodID, $stockField)
    {
        $netWei = $this->getNetWei($goodID);
        $stockToday = $this->getStockToday($stockField);
        $stockYesterday = $this->getStockYesterday($stockField);
        $production = $this->calculateProduction($netWei, $stockToday, $stockYesterday);
        $FFBGoodQty = $this->getFFBGoodQty();
        $yield = $this->calculateYield($production, $FFBGoodQty);

        return [
            'GoodID' => $goodID,
            'NetWei' => $netWei,
            'StockToday' => $stockToday,
            'StockYesterday' => $stockYesterday,
            'Production' => $production,
            'FFBGoodQty' => $FFBGoodQty,
            'Yield' => $yield,
            'YieldPercentage' => number_format($yield, 2) . '%',
        ];
    }

    protected function getNetWei($goodID)
    {
        return SalesPlan::whereBetween('SOPDate', [$this->startDate, $this->endDate])
            ->where('GoodID', $goodID)
            ->sum('NetWei');
    }

    protected function getStockToday($stockField)
    {
        return StockRecord::whereDate('record_date', $this->stockToday)
            ->value($stockField) ?? 0;
    }

    protected function getStockYesterday($stockField)
    {
        return StockRecord::whereDate('record_date', $this->stockYesterday)
            ->value($stockField) ?? 0;
    }

    protected function calculateProduction($netWei, $stockToday, $stockYesterday)
    {
        return $netWei + $stockToday - $stockYesterday;
    }

    protected function getFFBGoodQty()
    {
        return Production::whereBetween('Date', [$this->startDate, $this->endDate])
            ->sum('FFBGoodQty') * 1000;
    }

    protected function calculateYield($production, $FFBGoodQty)
    {
        return ($FFBGoodQty > 0) ? ($production / $FFBGoodQty) * 100 : 0;
    }

    protected function getDefaultProductionData($goodID)
    {
        return [
            'GoodID' => $goodID,
            'NetWei' => 0,
            'StockToday' => 0,
            'StockYesterday' => 0,
            'Production' => 0,
            'FFBGoodQty' => 0,
            'Yield' => 0,
            'YieldPercentage' => '0%',
        ];
    }

    protected function getTimeRangeLabel()
    {
        if ($this->isCustomRange) {
            return $this->startDate->translatedFormat('j M Y') . ' - ' . $this->endDate->translatedFormat('j M Y');
        }

        switch ($this->timeRangeType) {
            case 'day':
                return $this->startDate->translatedFormat('j F Y');
            case 'month':
                return $this->startDate->translatedFormat('F Y');
            case 'year':
                return $this->startDate->translatedFormat('Y');
            default:
                return $this->startDate->translatedFormat('j F Y');
        }
    }

    // Additional helper method for getting monthly breakdown
    public function getMonthlyProductionData(array $goodMap, $year)
    {
        $results = [];
        $currentMonth = Carbon::create($year, 1, 1);

        for ($month = 1; $month <= 12; $month++) {
            $monthlyService = new self($currentMonth, 'month');
            $monthlyData = $monthlyService->getProductionSummary($goodMap);
            $results[$currentMonth->format('F')] = $monthlyData;
            $currentMonth->addMonth();
        }

        return $results;
    }
}
