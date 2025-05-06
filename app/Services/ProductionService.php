<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\MAR\SalesPlan;
use App\Models\Dashboard\StockRecord;
use App\Models\PRO\Production;
use Illuminate\Support\Facades\Log;

class ProductionService
{
    protected $selectedDate;
    protected $startDate;
    protected $endDate;
    protected $subDate;
    protected $stockToday;
    protected $stockYesterday;
    protected $lastMonthEndDate;
    protected $timeRangeType; // 'day', 'month', 'year'

    public function __construct($date = null, $rangeType = 'month')
    {
        $this->setDateRange($date ?? now(), $rangeType);
    }

    public function setDateRange($date, $rangeType = 'month')
    {
        $this->timeRangeType = $rangeType;
        $date = Carbon::parse($date);

        switch ($rangeType) {
            case 'day':
                $this->selectedDate = $date->format('Y-m-d');
                $this->startDate = $date->format('Y-m-d');
                $this->endDate = $date;
                $this->stockToday = $date;
                $this->stockYesterday = $date->subDay()->format('Y-m-d');
                break;

            case 'month':
                $this->selectedDate = $date->format('Y-m-d');
                $this->startDate = $date->startOfMonth()->format('Y-m-d');
                $this->endDate = $date->endOfMonth();
                $this->stockToday = $date->endOfMonth();
                // $this->stockToday = $date->copy()->subDay()->format('Y-m-d');
                $this->stockYesterday = $date->copy()->subMonth()->endOfMonth()->format('Y-m-d');
                break;

            case 'year':
                $this->selectedDate = $date->format('Y-m-d');
                $this->startDate = $date->startOfYear()->format('Y-m-d');
                $this->stockToday = $date->endOfYear();
                $this->subDate = $date->copy()->subDay()->format('Y-m-d');
                $this->stockYesterday = $date->copy()->subYear()->endOfYear()->format('Y-m-d');
                break;
        }

        return $this;
    }

    public function getDailyProductionData($goodID, $stockField, $startDate, $endDate)
    {
        $results = [];
        $currentDate = Carbon::parse($startDate);
        $endDate = Carbon::parse($endDate);

        while ($currentDate <= $endDate) {
            $this->setDateRange($currentDate, 'day');
            $dailyData = $this->calculateProductionData($goodID, $stockField);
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
            'start_date' => $this->startDate,
            'end_date' => $this->endDate->format('Y-m-d'),
            'range_type' => $this->timeRangeType
        ];
    }
    protected function calculateProductionData($goodID, $stockField)
    {
        $netWei = $this->getNetWei($goodID);
        $stockToday = $this->getStockToday($stockField);
        $stockYesterday = $this->getStockYesterday($stockField);
        $production = $this->calculateProduction($netWei, $stockToday, $stockYesterday);
        $FFBGoodQty = $this->getFFBGoodQty();
        $yield = $this->calculateYeild($production, $FFBGoodQty);

        return [
            'GoodID' => $goodID,
            'NetWei' => $netWei,
            'StockToday' => $stockToday,
            'StockYesterday' => $stockYesterday,
            'Production' => $production,
            'FFBGoodQty' => $FFBGoodQty,
            'Yield' => $yield,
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

    protected function calculateYeild($production, $FFBGoodQty)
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
        ];
    }

    protected function getTimeRangeLabel()
    {
        switch ($this->timeRangeType) {
            case 'day':
                return Carbon::parse($this->selectedDate)->translatedFormat('j F Y');
            case 'month':
                return Carbon::parse($this->selectedDate)->translatedFormat('F Y');
            case 'year':
                return Carbon::parse($this->selectedDate)->translatedFormat('Y');
            default:
                return Carbon::parse($this->selectedDate)->translatedFormat('j F Y');
        }
    }
}
