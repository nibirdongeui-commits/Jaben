<?php
declare(strict_types=1);

// GET /passenger/ride_status.php?ride_id=12 - FR-PAS-05, FR-PAS-06
// Polled every 3 seconds by the trip panel (docs/design/api-spec.md section 3).
// Without ride_id it returns the passenger's newest ride, so the page can resume after a reload.

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth_guard.php';

require_method('GET');
$user = require_role('passenger');

$sql = 'SELECT r.ride_id, r.status, r.pickup_address, r.dropoff_address,
               r.pickup_lat, r.pickup_lng, r.dropoff_lat, r.dropoff_lng,
               r.distance_km, r.duration_min, r.estimated_fare, r.final_fare,
               r.driver_id, u.full_name, d.vehicle_model, d.plate_number, d.rating_avg,
               d.current_lat, d.current_lng,
               (SELECT COUNT(*) FROM ratings rt WHERE rt.ride_id = r.ride_id) AS rated
        FROM rides r
        LEFT JOIN drivers d ON d.driver_id = r.driver_id
        LEFT JOIN users u ON u.user_id = d.user_id
        WHERE r.passenger_id = ?';

if (isset($_GET['ride_id'])) {
    $ride_id = filter_var($_GET['ride_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($ride_id === false) {
        send_json(false, 'ride_id must be a positive number', null, 400);
    }
    $stmt = $pdo->prepare($sql . ' AND r.ride_id = ?');
    $stmt->execute([$user['user_id'], $ride_id]);
} else {
    $stmt = $pdo->prepare($sql . ' ORDER BY r.ride_id DESC LIMIT 1');
    $stmt->execute([$user['user_id']]);
}
$ride = $stmt->fetch();

if (!$ride) {
    if (isset($_GET['ride_id'])) {
        send_json(false, 'Ride not found', null, 404);
    }
    send_json(true, 'No rides yet', null);
}

send_json(true, 'Ride status', [
    'ride_id'         => (int)$ride['ride_id'],
    'status'          => $ride['status'],
    'pickup_address'  => $ride['pickup_address'],
    'dropoff_address' => $ride['dropoff_address'],
    'pickup_lat'      => (float)$ride['pickup_lat'],
    'pickup_lng'      => (float)$ride['pickup_lng'],
    'dropoff_lat'     => (float)$ride['dropoff_lat'],
    'dropoff_lng'     => (float)$ride['dropoff_lng'],
    'distance_km'     => (float)$ride['distance_km'],
    'duration_min'    => (int)$ride['duration_min'],
    'estimated_fare'  => (float)$ride['estimated_fare'],
    'final_fare'      => $ride['final_fare'] === null ? null : (float)$ride['final_fare'],
    'rated'           => (int)$ride['rated'] > 0,
    'driver'          => $ride['driver_id'] === null ? null : [
        'driver_id'     => (int)$ride['driver_id'],
        'full_name'     => $ride['full_name'],
        'vehicle_model' => $ride['vehicle_model'],
        'plate_number'  => $ride['plate_number'],
        'rating_avg'    => (float)$ride['rating_avg'],
        'lat'           => $ride['current_lat'] === null ? null : (float)$ride['current_lat'],
        'lng'           => $ride['current_lng'] === null ? null : (float)$ride['current_lng'],
    ],
]);
