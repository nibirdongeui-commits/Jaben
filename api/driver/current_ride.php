<?php
declare(strict_types=1);

// GET /driver/current_ride.php - US-10
// Polled every 3 seconds by the driver dashboard. data is null when there is no active ride.
// Also returns the driver's own online state and position so the page can show them after a reload.

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth_guard.php';
require_once __DIR__ . '/../config/ride_rules.php';

require_method('GET');
$user = require_role('driver');

$me = $pdo->prepare('SELECT is_online, current_lat, current_lng, rating_avg FROM drivers WHERE driver_id = ?');
$me->execute([$user['driver_id']]);
$driver = $me->fetch();

$stmt = $pdo->prepare(
    'SELECT r.ride_id, r.status, r.pickup_address, r.dropoff_address,
            r.pickup_lat, r.pickup_lng, r.dropoff_lat, r.dropoff_lng,
            r.distance_km, r.duration_min, r.estimated_fare, u.full_name AS passenger_name
     FROM rides r JOIN users u ON u.user_id = r.passenger_id
     WHERE r.driver_id = ? AND r.status IN (' . ride_active_sql() . ')
     ORDER BY r.ride_id DESC LIMIT 1'
);
$stmt->execute([$user['driver_id']]);
$ride = $stmt->fetch();

send_json(true, $ride ? 'Current ride' : 'No active ride', [
    'driver' => [
        'is_online'  => (bool)$driver['is_online'],
        'lat'        => $driver['current_lat'] === null ? null : (float)$driver['current_lat'],
        'lng'        => $driver['current_lng'] === null ? null : (float)$driver['current_lng'],
        'rating_avg' => (float)$driver['rating_avg'],
    ],
    'ride' => !$ride ? null : [
        'ride_id'         => (int)$ride['ride_id'],
        'status'          => $ride['status'],
        'passenger_name'  => $ride['passenger_name'],
        'pickup_address'  => $ride['pickup_address'],
        'dropoff_address' => $ride['dropoff_address'],
        'pickup_lat'      => (float)$ride['pickup_lat'],
        'pickup_lng'      => (float)$ride['pickup_lng'],
        'dropoff_lat'     => (float)$ride['dropoff_lat'],
        'dropoff_lng'     => (float)$ride['dropoff_lng'],
        'distance_km'     => (float)$ride['distance_km'],
        'duration_min'    => (int)$ride['duration_min'],
        'estimated_fare'  => (float)$ride['estimated_fare'],
    ],
]);
