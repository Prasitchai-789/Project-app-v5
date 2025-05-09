<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeocodingService
{
    public function getCoordinatesFromAddress(string $address): ?array
    {
        $response = Http::get('https://maps.googleapis.com/maps/api/geocode/json', [
            'address' => $address,
            'key' => config('services.google.maps_api_key')
        ]);

        $data = $response->json();

        if ($data['status'] === 'OK' && !empty($data['results'])) {
            return $data['results'][0]['geometry']['location'];
        }

        return null;
    }

    public function getAddressFromCoordinates(float $lat, float $lng): ?string
    {
        $response = Http::get('https://maps.googleapis.com/maps/api/geocode/json', [
            'latlng' => "$lat,$lng",
            'key' => config('services.google.maps_api_key')
        ]);

        $data = $response->json();

        if ($data['status'] === 'OK' && !empty($data['results'])) {
            return $data['results'][0]['formatted_address'];
        }

        return null;
    }
}
