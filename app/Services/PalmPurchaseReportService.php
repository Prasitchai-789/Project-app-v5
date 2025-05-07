<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\WIN\WebappPOInv;
use App\Models\WIN\POInvHD;
use Illuminate\Support\Facades\Log;

class PalmPurchaseReportService
{
    protected $selectedDate;
    protected $startDate;
    protected $endDate;
    protected $locale;
    protected $rangeType; // 'day', 'month', 'year', 'range'
    protected $isCustomRange = false;

    public function __construct($date = null, $rangeType = 'month', $startDate = null, $endDate = null, $locale = 'th')
    {
        $this->setLocale($locale);
        $this->setDateRange($date ?? now(), $rangeType, $startDate, $endDate);
    }

    public function setDateRange($date, $rangeType = 'month', $startDate = null, $endDate = null)
    {
        $this->rangeType = $rangeType;
        $date = Carbon::parse($date);

        if ($rangeType === 'range' && $startDate && $endDate) {
            $this->isCustomRange = true;
            $this->startDate = Carbon::parse($startDate)->startOfDay();
            $this->endDate = Carbon::parse($endDate)->endOfDay();
            $this->selectedDate = $this->startDate;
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

            $this->selectedDate = $date;
        }

        return $this;
    }

    public function setLocale($locale)
    {
        Carbon::setLocale($locale);
        $this->locale = $locale;
        return $this;
    }

    public function getLatestDocumentDate()
    {
        return POInvHD::max('DocuDate');
    }

    public function getYearlySummary($year = null)
    {
        $year = $year ?? $this->selectedDate->year;
        $startDate = Carbon::create($year, 1, 1)->startOfDay();
        $endDate = Carbon::create($year, 12, 31)->endOfDay();

        return $this->calculateSummary($startDate, $endDate, 'yearly');
    }

    public function getMonthlySummary($year = null, $month = null)
    {
        $year = $year ?? $this->selectedDate->year;
        $month = $month ?? $this->selectedDate->month;

        $startDate = Carbon::create($year, $month, 1)->startOfDay();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();

        return $this->calculateSummary($startDate, $endDate, 'monthly');
    }

    public function getDateRangeSummary($startDate, $endDate)
    {
        $startDate = Carbon::parse($startDate)->startOfDay();
        $endDate = Carbon::parse($endDate)->endOfDay();

        return $this->calculateSummary($startDate, $endDate, 'range');
    }

    public function getDailyBreakdown($startDate = null, $endDate = null)
    {
        $startDate = $startDate ? Carbon::parse($startDate) : $this->startDate;
        $endDate = $endDate ? Carbon::parse($endDate) : $this->endDate;

        $results = [];
        $currentDate = $startDate->copy();

        while ($currentDate <= $endDate) {
            $dailySummary = $this->calculateSummary(
                $currentDate->copy()->startOfDay(),
                $currentDate->copy()->endOfDay(),
                'daily'
            );

            $results[$currentDate->format('Y-m-d')] = $dailySummary;
            $currentDate->addDay();
        }

        return $results;
    }

    protected function calculateSummary($startDate, $endDate, $periodType)
    {
        try {
            $query = WebappPOInv::whereBetween('DocuDate', [$startDate, $endDate]);

            $totalPalm = $query->sum('GoodNet');
            $totalAmnt2 = $query->sum('Amnt2');
            $totalItem = $query->count();

            $totalPalmWithAmnt2 = (clone $query)->where('Amnt2', '!=', 0)->sum('GoodNet');

            $avgPrice = ($totalAmnt2 > 0 && $totalPalmWithAmnt2 > 0)
                ? ($totalAmnt2 / $totalPalmWithAmnt2)
                : 0;

            return [
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
                'total_palm' => $totalPalm,
                'total_amnt2' => $periodType === 'yearly' ? $totalAmnt2 / 1000000 : $totalAmnt2,
                'total_item' => $totalItem,
                'total_palm_with_amnt2' => $totalPalmWithAmnt2,
                'avg_price' => $avgPrice,
                'period_type' => $periodType,
                'period_label' => $this->getPeriodLabel($startDate, $endDate, $periodType),
                'is_custom_range' => $periodType === 'range'
            ];
        } catch (\Throwable $e) {
            Log::error("Error calculating palm purchase summary: " . $e->getMessage());
            return $this->getEmptySummary($startDate, $endDate, $periodType);
        }
    }

    protected function getPeriodLabel($startDate, $endDate, $periodType)
    {
        switch ($periodType) {
            case 'daily':
                return $startDate->translatedFormat('j F Y');

            case 'monthly':
                return $startDate->translatedFormat('F Y');

            case 'yearly':
                return $startDate->year + ($this->locale === 'th' ? 543 : 0);

            case 'range':
                return $startDate->translatedFormat('j M Y') . ' - ' . $endDate->translatedFormat('j M Y');

            default:
                return $startDate->translatedFormat('j F Y');
        }
    }

    protected function getEmptySummary($startDate, $endDate, $periodType)
    {
        return [
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'total_palm' => 0,
            'total_amnt2' => 0,
            'total_item' => 0,
            'total_palm_with_amnt2' => 0,
            'avg_price' => 0,
            'period_type' => $periodType,
            'period_label' => $this->getPeriodLabel($startDate, $endDate, $periodType),
            'is_custom_range' => $periodType === 'range'
        ];
    }

    public function getMonthlyBreakdown($year = null)
    {
        $year = $year ?? $this->selectedDate->year;
        $results = [];

        for ($month = 1; $month <= 12; $month++) {
            $monthlySummary = $this->getMonthlySummary($year, $month);
            $results[Carbon::create($year, $month, 1)->translatedFormat('F')] = $monthlySummary;
        }

        return $results;
    }
}
