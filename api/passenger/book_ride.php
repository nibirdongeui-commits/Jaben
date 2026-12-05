<?php
declare(strict_types=1);

// POST /passenger/book_ride.php - FR-PAS-04, FR-PAS-05, FR-MATCH-01 to FR-MATCH-08
// (docs/design/api-spec.md section 3, docs/design/sequence-book-ride.md)

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth_guard.php';
require_once __DIR__ . '/../config/fare.php';

require_method('POST');
$user = require_role('passenger');

$input = get_json_input();
$pickup  = read_point($input, 'pickup_lat', 'pickup_lng');
$dropoff = read_point($input, 'dropoff_lat', 'dropoff_lng');
$pickup_address  = trim((string)($input['pickup_address'] ?? ''));
$dropoff_address = trim((string)($input['dropoff_address'] ?? ''));

if ($pickup === null || $dropoff === null) {
    send_json(false, 'Pickup and drop-off must be valid coordinates', null, 400);
}
if ($pickup_address === '' || $dropoff_address === ''
    || mb_strlen($pickup_address) > 255 || mb_strlen($dropoff_address) > 255) {
    send_json(false, 'Pickup and drop-off addresses are required (max 255 characters)', null, 400);
}

const ACTIVE_STATUSES = "'REQUESTED', 'MATCHED', 'DRIVER_ARRIVED', 'IN_PROGRESS'";

// One active ride per passenger (state-trip.md, "Active ride").
$stmt = $pdo->prepare(
    'SELECT ride_id FROM rides WHERE passenger_id = ? AND status IN (' . ACTIVE_STATUSES . ') LIMIT 1'
);
$stmt->execute([$user['user_id']]);
if ($stmt->fetch()) {
    send_json(false, 'You already have an active ride', null, 409);
}

// The server always calculates the price itself; a fare sent by the browser is ignored.
// Reject rides outside the supported service area. if (     !is_in_service_area($pickup[0], $pickup[1]) ||     !is_in_service_area($dropoff[0], $dropoff[1]) ) {     send_json(         false,         'Pickup or destination is outside the Jaben service area.',         null,         400     ); }  $quote = quote_fare($pdo, $pickup, $dropoff);
if (isset($quote['error'])) {
    send_json(false, $quote['error'], null, 500);
}

// 1. Save the ride as REQUESTED.
$stmt = $pdo->prepare(
    'INSERT INTO rides (passenger_id, pickup_lat, pickup_lng, pickup_address,
                        dropoff_lat, dropoff_lng, dropoff_address,
                        distance_km, duration_min, estimated_fare, status)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, \'REQUESTED\')'
);
$stmt->execute([
    $user['user_id'], $pickup[0], $pickup[1], $pickup_address,
    $dropoff[0], $dropoff[1], $dropoff_address,
    $quote['distance_km'], $quote['duration_min'], $quote['estimated_fare'],
]);
$ride_id = (int)$pdo->lastInsertId();

// 2. Online, active drivers who are not on another ride (FR-MATCH-01).
$drivers = $pdo->query(
    'SELECT d.driver_id, d.current_lat, d.current_lng, d.rating_avg
     FROM drivers d
     JOIN users u ON u.user_id = d.user_id
     WHERE d.is_online = 1
       AND u.status = \'active\'
       AND d.current_lat IS NOT NULL AND d.current_lng IS NOT NULL
       AND d.driver_id NOT IN (
           SELECT driver_id FROM rides
           WHERE driver_id IS NOT NULL AND status IN (' . ACTIVE_STATUSES . ')
       )'
)->fetchAll();

// 3. Write them to a temporary CSV file for the matcher (engine-design.md section 4.2).
$csv_path = tempnam(sys_get_temp_dir(), 'jaben_drivers_');
$lines = ["driver_id,current_lat,current_lng,rating_avg"];
foreach ($drivers as $d) {
    $lines[] = sprintf('%d,%s,%s,%s', $d['driver_id'], $d['current_lat'], $d['current_lng'], $d['rating_avg']);
}
file_put_contents($csv_path, implode("\n", $lines) . "\n");

try {
    $match = run_engine('driver_matcher', [$pickup[0], $pickup[1], $csv_path]);
} finally {
    // Always remove the temporary file, also when the matcher fails.
    @unlink($csv_path);
}

$cancel = $pdo->prepare('UPDATE rides SET status = \'CANCELLED\' WHERE ride_id = ?');

if (isset($match['error'])) {
    $cancel->execute([$ride_id]);
    send_json(false, $match['error'], null, 500);
}

// 4a. No driver within 5 km: the ride is stored as CANCELLED (FR-MATCH-06).
if (!isset($match['matched_driver_id'])) {
    $cancel->execute([$ride_id]);
    send_json(true, 'No driver found', [
        'ride_id' => $ride_id,
        'status'  => 'CANCELLED',
        'estimated_fare' => $quote['estimated_fare'],
        'driver'  => null,
    ]);
}

// 4b. Driver found: the ride becomes MATCHED.
$driver_id = (int)$match['matched_driver_id'];
$pdo->prepare('UPDATE rides SET driver_id = ?, status = \'MATCHED\' WHERE ride_id = ?')
    ->execute([$driver_id, $ride_id]);

$stmt = $pdo->prepare(
    'SELECT d.driver_id, u.full_name, d.vehicle_model, d.plate_number, d.rating_avg
     FROM drivers d JOIN users u ON u.user_id = d.user_id
     WHERE d.driver_id = ?'
);
$stmt->execute([$driver_id]);
$driver = $stmt->fetch();

send_json(true, 'Driver assigned', [
    'ride_id'        => $ride_id,
    'status'         => 'MATCHED',
    'estimated_fare' => $quote['estimated_fare'],
    'driver'         => [
        'driver_id'     => $driver_id,
        'full_name'     => $driver['full_name'],
        'vehicle_model' => $driver['vehicle_model'],
        'plate_number'  => $driver['plate_number'],
        'rating_avg'    => (float)$driver['rating_avg'],
        'distance_km'   => (float)$match['distance_km'],
        'eta_min'       => (int)$match['eta_min'],
    ],
], 201);
