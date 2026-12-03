<?php
declare(strict_types=1);

/*
 * geo.php - coordinate helpers used by the passenger API.
 * The same Haversine formula as engine/src/matcher.cpp (FR-MATCH-02).
 * Source: standard Haversine great-circle formula, Earth radius 6371 km.
 */

const EARTH_RADIUS_KM = 6371.0;
const AVG_CITY_SPEED_KMH = 20.0;

function haversine_km(float $lat1, float $lng1, float $lat2, float $lng2): float
{
    $d_lat = deg2rad($lat2 - $lat1);
    $d_lng = deg2rad($lng2 - $lng1);
    $a = sin($d_lat / 2) ** 2
       + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($d_lng / 2) ** 2;
    return 2 * EARTH_RADIUS_KM * asin(min(1.0, sqrt($a)));
}

/* Trip time in whole minutes at average city speed (20 km/h). */
function trip_minutes(float $distance_km): int
{
    return (int)ceil($distance_km / AVG_CITY_SPEED_KMH * 60);
}

/*
 * Reads a latitude/longitude pair from the request body.
 * Returns null if a value is missing, not a number, or out of range.
 */
function read_point(array $input, string $lat_key, string $lng_key): ?array
{
    $lat = $input[$lat_key] ?? null;
    $lng = $input[$lng_key] ?? null;
    if (!is_numeric($lat) || !is_numeric($lng)) {
        return null;
    }
    $lat = (float)$lat;
    $lng = (float)$lng;
    if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
        return null;
    }
    return [$lat, $lng];
}
