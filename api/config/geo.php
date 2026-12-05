<?php
declare(strict_types=1);

/*
 * geo.php - coordinate helpers and service area validation.
 */

const EARTH_RADIUS_KM = 6371.0;
const AVG_CITY_SPEED_KMH = 20.0;

// Proposed Jaben service area: Dhaka and surrounding areas.
const SERVICE_MIN_LAT = 23.60;
const SERVICE_MAX_LAT = 24.10;
const SERVICE_MIN_LNG = 90.20;
const SERVICE_MAX_LNG = 90.65;

function haversine_km(
    float $lat1,
    float $lng1,
    float $lat2,
    float $lng2
): float {
    $d_lat = deg2rad($lat2 - $lat1);
    $d_lng = deg2rad($lng2 - $lng1);

    $a = sin($d_lat / 2) ** 2
       + cos(deg2rad($lat1))
       * cos(deg2rad($lat2))
       * sin($d_lng / 2) ** 2;

    return 2 * EARTH_RADIUS_KM
        * asin(min(1.0, sqrt($a)));
}

function trip_minutes(float $distance_km): int
{
    return (int)ceil(
        $distance_km / AVG_CITY_SPEED_KMH * 60
    );
}

function read_point(
    array $input,
    string $lat_key,
    string $lng_key
): ?array {
    $lat = $input[$lat_key] ?? null;
    $lng = $input[$lng_key] ?? null;

    if (!is_numeric($lat) || !is_numeric($lng)) {
        return null;
    }

    $lat = (float)$lat;
    $lng = (float)$lng;

    if (
        !is_finite($lat) ||
        !is_finite($lng) ||
        $lat < -90 ||
        $lat > 90 ||
        $lng < -180 ||
        $lng > 180
    ) {
        return null;
    }

    return [$lat, $lng];
}

/*
 * Check whether a location is inside
 * the supported Jaben service area.
 */
function is_in_service_area(
    float $lat,
    float $lng
): bool {
    return $lat >= SERVICE_MIN_LAT
        && $lat <= SERVICE_MAX_LAT
        && $lng >= SERVICE_MIN_LNG
        && $lng <= SERVICE_MAX_LNG;
}
