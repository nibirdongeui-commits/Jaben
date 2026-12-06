<?php
declare(strict_types=1);

// POST /driver/update_status.php - US-11, FR-PAS-06, FR-FARE-06
// Request: { "ride_id": 12, "status": "DRIVER_ARRIVED" }.
// Only MATCHED -> DRIVER_ARRIVED -> IN_PROGRESS -> COMPLETED (state-trip.md), else 409.
// On COMPLETED: final_fare = estimated_fare, completed_at = now, driver now stands at the drop-off.

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth_guard.php';
require_once __DIR__ . '/../config/ride_rules.php';

require_method('POST');
$user = require_role('driver');

$input = get_json_input();
$ride_id = filter_var($input['ride_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$new_status = (string)($input['status'] ?? '');

if ($ride_id === false || $ride_id === null) {
    send_json(false, 'ride_id must be a positive number', null, 400);
}
if (!in_array($new_status, ['DRIVER_ARRIVED', 'IN_PROGRESS', 'COMPLETED'], true)) {
    send_json(false, 'status must be DRIVER_ARRIVED, IN_PROGRESS or COMPLETED', null, 400);
}

$stmt = $pdo->prepare(
    'SELECT status, estimated_fare, dropoff_lat, dropoff_lng FROM rides WHERE ride_id = ? AND driver_id = ?'
);
$stmt->execute([$ride_id, $user['driver_id']]);
$ride = $stmt->fetch();

if (!$ride) {
    send_json(false, 'Ride not found', null, 404);
}
if (!ride_can_advance($ride['status'], $new_status)) {
    send_json(false, 'Illegal status change', ['from' => $ride['status'], 'to' => $new_status], 409);
}

if ($new_status === 'COMPLETED') {
    $update = $pdo->prepare(
        "UPDATE rides SET status = 'COMPLETED', final_fare = estimated_fare, completed_at = NOW()
         WHERE ride_id = ? AND status = 'IN_PROGRESS'"
    );
    $update->execute([$ride_id]);
    // The trip ends at the drop-off, so the driver's position moves there for the next match.
    $pdo->prepare('UPDATE drivers SET current_lat = ?, current_lng = ? WHERE driver_id = ?')
        ->execute([$ride['dropoff_lat'], $ride['dropoff_lng'], $user['driver_id']]);
} else {
    // Repeat the old status in the WHERE so a cancel at the same moment can't be overwritten.
    $update = $pdo->prepare('UPDATE rides SET status = ? WHERE ride_id = ? AND status = ?');
    $update->execute([$new_status, $ride_id, $ride['status']]);
}

if ($update->rowCount() === 0) {
    send_json(false, 'Illegal status change', null, 409);
}

send_json(true, 'Status updated', [
    'ride_id'    => $ride_id,
    'status'     => $new_status,
    'final_fare' => $new_status === 'COMPLETED' ? (float)$ride['estimated_fare'] : null,
]);
