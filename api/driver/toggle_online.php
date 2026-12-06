<?php
declare(strict_types=1);

// POST /driver/toggle_online.php - US-09
// Request: { "is_online": true }. A driver can't go offline during an active ride (409).

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth_guard.php';
require_once __DIR__ . '/../config/ride_rules.php';

require_method('POST');
$user = require_role('driver');

$input = get_json_input();
if (!array_key_exists('is_online', $input) || !is_bool($input['is_online'])) {
    send_json(false, 'is_online must be true or false', null, 400);
}
$is_online = $input['is_online'];

if (!$is_online) {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM rides WHERE driver_id = ? AND status IN (' . ride_active_sql() . ')');
    $stmt->execute([$user['driver_id']]);
    if ((int)$stmt->fetchColumn() > 0) {
        send_json(false, 'You cannot go offline during an active ride', null, 409);
    }
}

$pdo->prepare('UPDATE drivers SET is_online = ? WHERE driver_id = ?')
    ->execute([$is_online ? 1 : 0, $user['driver_id']]);

send_json(true, $is_online ? 'You are online' : 'You are offline', ['is_online' => $is_online]);
