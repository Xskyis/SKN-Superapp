<?php

namespace App\Services;

use App\Models\Assignment;
use App\Models\WorkLocation;

class GeofencingService
{
    public function distanceMeters(float $fromLat, float $fromLng, float $toLat, float $toLng): int
    {
        $earthRadius = 6371000;
        $latFrom = deg2rad($fromLat);
        $latTo = deg2rad($toLat);
        $latDelta = deg2rad($toLat - $fromLat);
        $lngDelta = deg2rad($toLng - $fromLng);

        $a = sin($latDelta / 2) ** 2
            + cos($latFrom) * cos($latTo) * sin($lngDelta / 2) ** 2;

        return (int) round($earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a)));
    }

    public function validateWorkLocation(WorkLocation $location, float $lat, float $lng): array
    {
        $distance = $this->distanceMeters($lat, $lng, (float) $location->latitude, (float) $location->longitude);

        return [
            'distance_meters' => $distance,
            'is_valid' => $distance <= (int) $location->radius_meters,
        ];
    }

    public function validateAssignment(Assignment $assignment, float $lat, float $lng): array
    {
        if ($assignment->latitude === null || $assignment->longitude === null || $assignment->radius_meters === null) {
            return ['distance_meters' => null, 'is_valid' => false];
        }

        $distance = $this->distanceMeters($lat, $lng, (float) $assignment->latitude, (float) $assignment->longitude);

        return [
            'distance_meters' => $distance,
            'is_valid' => $distance <= (int) $assignment->radius_meters,
        ];
    }
}
