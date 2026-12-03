<?php
declare(strict_types=1);

/*
 * fare.php - builds a fare quote for a trip (FR-PAS-02, FR-FARE-01, FR-FARE-02, FR-FARE-05).
 * Used by estimate_fare.php and book_ride.php, so both always give the same price.
 */

require_once __DIR__ . '/geo.php';
require_once __DIR__ . '/engine.php';

/* The newest row of fare_rules is the current price list (FR-FARE-02). */
function current_fare_rules(PDO $pdo): array
{
    $row = $pdo->query(
        'SELECT base_fare, per_km_rate, per_min_rate, surge_multiplier
         FROM fare_rules ORDER BY rule_id DESC LIMIT 1'
    )->fetch();
    if (!$row) {
        // Defaults from the SRS, used only if the table is empty.
        return ['base_fare' => 50.00, 'per_km_rate' => 22.00, 'per_min_rate' => 3.50, 'surge_multiplier' => 1.00];
    }
    return array_map('floatval', $row);
}

/*
 * Returns ['distance_km', 'duration_min', 'estimated_fare', 'breakdown' => [...]]
 * or ['error' => message].
 */
function quote_fare(PDO $pdo, array $pickup, array $dropoff): array
{
    $distance_km = round(haversine_km($pickup[0], $pickup[1], $dropoff[0], $dropoff[1]), 2);
    $duration_min = trip_minutes($distance_km);
    $rules = current_fare_rules($pdo);

    $result = run_engine('fare_calculator', [
        $distance_km,
        $duration_min,
        $rules['base_fare'],
        $rules['per_km_rate'],
        $rules['per_min_rate'],
        $rules['surge_multiplier'],
    ]);
    if (isset($result['error'])) {
        return ['error' => $result['error']];
    }

    return [
        'distance_km'    => $distance_km,
        'duration_min'   => $duration_min,
        'estimated_fare' => (float)$result['estimated_fare'],
        'breakdown'      => [
            'base'          => (float)$result['base'],
            'distance_part' => (float)$result['distance_part'],
            'time_part'     => (float)$result['time_part'],
            'surge'         => (float)$result['surge'],
            'surge_part'    => (float)$result['surge_part'],
        ],
    ];
}
