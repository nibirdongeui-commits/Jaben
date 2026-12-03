<?php
declare(strict_types=1);

// GET  /admin/manage_users.php - list users (FR-ADM-02)
// POST /admin/manage_users.php - suspend or reactivate a user (FR-ADM-02)
// (docs/design/api-spec.md section 5)

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth_guard.php';

$admin = require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $users = $pdo->query(
        'SELECT user_id, full_name, email, role, status FROM users ORDER BY user_id'
    )->fetchAll();
    foreach ($users as &$u) {
        $u['user_id'] = (int)$u['user_id'];
    }
    send_json(true, 'Users', $users);
}

require_method('POST');

$input = get_json_input();
$user_id = filter_var($input['user_id'] ?? null, FILTER_VALIDATE_INT);
$status  = (string)($input['status'] ?? '');

if ($user_id === false || $user_id === null || $user_id <= 0
    || !in_array($status, ['active', 'suspended'], true)) {
    send_json(false, 'user_id and a status of "active" or "suspended" are required', null, 400);
}
if ($user_id === $admin['user_id']) {
    send_json(false, 'You cannot change your own account status', null, 409);
}

$stmt = $pdo->prepare('SELECT user_id FROM users WHERE user_id = ?');
$stmt->execute([$user_id]);
if (!$stmt->fetch()) {
    send_json(false, 'User not found', null, 404);
}

$pdo->prepare('UPDATE users SET status = ? WHERE user_id = ?')->execute([$status, $user_id]);

// A suspended driver is taken offline so the matcher no longer picks them.
if ($status === 'suspended') {
    $pdo->prepare('UPDATE drivers SET is_online = 0 WHERE user_id = ?')->execute([$user_id]);
}

send_json(true, $status === 'suspended' ? 'User suspended' : 'User reactivated', [
    'user_id' => $user_id,
    'status'  => $status,
]);
