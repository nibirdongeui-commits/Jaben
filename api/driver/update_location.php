<?php
declare(strict_types=1);

// POST /driver/update_location.php - the matcher uses this position (FR-MATCH-01).
// Request: { "lat": 23.7808, "lng": 90.4071 }. 400 if out of range.

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth_guard.php';
require_once __DIR__ . '/../config/geo.php';

require_method('POST');
$user = require_role('driver');

$point = read_point(get_json_input(), 'lat', 'lng');
if ($point === null) {
    send_json(false, 'Location must be valid coordinates', null, 400);
}

$pdo->prepare('UPDATE drivers SET current_lat = ?, current_lng = ? WHERE driver_id = ?')
    ->execute([$point[0], $point[1], $user['driver_id']]);

send_json(true, 'Location updated', ['lat' => $point[0], 'lng' => $point[1]]);
