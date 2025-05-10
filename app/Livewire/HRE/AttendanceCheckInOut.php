<?php

namespace App\Livewire\HRE;

use Livewire\Component;
use App\Services\GeocodingService;

class AttendanceCheckInOut extends Component
{
    public $latitude;
    public $longitude;
    public $address;
    public $status = '';
    public $show = '';
    public $barcode = '';
    public $isInAllowedArea = false;
    protected $listeners = ['barcodeScanned'];

public function barcodeScanned($barcode)
{
    $this->barcode = $barcode;
}

    public function getLocation()
    {
        $this->dispatch('get-location');
    }

    public function updatedLatitude()
    {
        $this->validateLocation();
    }

    public function updatedLongitude()
    {
        $this->validateLocation();
    }
    protected function validateLocation()
    {
        if (!$this->latitude || !$this->longitude) {
            return;
        }

        $geocodingService = app(GeocodingService::class);
        $this->address = $geocodingService->getAddressFromCoordinates(
            $this->latitude,
            $this->longitude
        );

        // ตรวจสอบว่าอยู่ในพื้นที่ที่อนุญาต (ตัวอย่างเช็คจากพิกัด)
        $this->isInAllowedArea = $this->checkAllowedArea(
            $this->latitude,
            $this->longitude
        );
    }

    protected function checkAllowedArea($lat, $lng): bool
    {
        // ตัวอย่าง: ตรวจสอบว่าอยู่ในรัศมี 500 เมตรจากจุดที่กำหนด
        $officeLat = 17.59759;
        $officeLng = 103.85780;
        $allowedRadius = 300; // เมตร
        $distance = $this->calculateDistance(
            $lat, $lng, $officeLat, $officeLng
        );

        return $distance <= $allowedRadius;
    }
    protected function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // รัศมีโลกในหน่วยเมตร

        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));

        return $angle * $earthRadius;
    }

    public function checkIn()
    {
        $this->show = 'OK';
    }

    public function render()
    {
        return view('livewire.hre.attendance-check-in-out');
    }
}
