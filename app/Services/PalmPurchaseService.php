<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\WIN\WebappPOInv;
use App\Models\WIN\POInvHD;
use Illuminate\Support\Facades\Log;

class PalmPurchaseService
{
    protected $selectedDate;
    protected $startDate;
    protected $endDate;
    protected $locale;

    public function __construct($date = null, $locale = 'th')
    {
        $this->setLocale($locale);
        $this->setDate($date ?? now());
    }

    public function setDate($date)
    {
        $this->selectedDate = Carbon::parse($date);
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

        return $this->calculateSummary($startDate, $endDate, true);
    }

    public function getMonthlySummary($year = null, $month = null)
    {
        $year = $year ?? $this->selectedDate->year;
        $month = $month ?? $this->selectedDate->month;

        $startDate = Carbon::create($year, $month, 1)->startOfDay();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();

        return $this->calculateSummary($startDate, $endDate);
    }

    protected function calculateSummary($startDate, $endDate, $isYearly = false)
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
                'total_amnt2' => $isYearly ? $totalAmnt2 / 1000000 : $totalAmnt2,
                'total_item' => $totalItem,
                'total_palm_with_amnt2' => $totalPalmWithAmnt2,
                'avg_price' => $avgPrice,
                'period_type' => $isYearly ? 'yearly' : 'monthly',
                'period_label' => $isYearly
                    ? $startDate->year + ($this->locale === 'th' ? 543 : 0)
                    : $startDate->translatedFormat('F Y')
            ];
        } catch (\Throwable $e) {
            Log::error("Error calculating palm purchase summary: " . $e->getMessage());
            return $this->getEmptySummary($startDate, $endDate, $isYearly);
        }
    }

    protected function getEmptySummary($startDate, $endDate, $isYearly)
    {
        return [
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'total_palm' => 0,
            'total_amnt2' => 0,
            'total_item' => 0,
            'total_palm_with_amnt2' => 0,
            'avg_price' => 0,
            'period_type' => $isYearly ? 'yearly' : 'monthly',
            'period_label' => $isYearly
                ? $startDate->year + ($this->locale === 'th' ? 543 : 0)
                : $startDate->translatedFormat('F Y')
        ];
    }
}
