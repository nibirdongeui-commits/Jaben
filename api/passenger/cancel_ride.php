<?php
declare(strict_types=1);

// POST /passenger/cancel_ride.php - FR-PAS-07
// Request: { "ride_id": 12 }. Allowed only in REQUESTED or MATCHED (state-trip.md).

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth_guard.php';
require_once __DIR__ . '/../config/ride_rules.php';

require_method('POST');
$user = require_role('passenger');

$input = get_json_input();
$ride_id = filter_var($input['ride_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($ride_id === false || $ride_id === null) {
    send_json(false, 'ride_id must be a positive number', null, 400);
}

$stmt = $pdo->prepare('SELECT status FROM rides WHERE ride_id = ? AND passenger_id = ?');
$stmt->execute([$ride_id, $user['user_id']]);
$status = $stmt->fetchColumn();

if ($status === false) {
    send_json(false, 'Ride not found', null, 404);
}
if (!ride_can_cancel($status)) {
    send_json(false, 'Ride can no longer be cancelled', ['ride_id' => $ride_id, 'status' => $status], 409);
}

// The status check is repeated in the UPDATE so a driver's click at the same moment can't be lost.
$update = $pdo->prepare(
    "UPDATE rides SET status = 'CANCELLED' WHERE ride_id = ? AND status IN ('REQUESTED', 'MATCHED')"
);
$update->execute([$ride_id]);
if ($update->rowCount() === 0) {
    send_json(false, 'Ride can no longer be cancelled', null, 409);
}

send_json(true, 'Ride cancelled', ['ride_id' => $ride_id, 'status' => 'CANCELLED']);
