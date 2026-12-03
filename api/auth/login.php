<?php
declare(strict_types=1);

// POST /auth/login.php - FR-AUTH-03 (docs/design/api-spec.md section 2)

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/response.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(false, 'Method not allowed', null, 405);
}

$input = get_json_input();
$email    = trim((string)($input['email'] ?? ''));
$password = (string)($input['password'] ?? '');

if ($email === '' || $password === '') {
    send_json(false, 'Email and password are required', null, 400);
}

$stmt = $pdo->prepare(
    'SELECT user_id, full_name, email, phone, password_hash, role, status FROM users WHERE email = ? LIMIT 1'
);
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    send_json(false, 'Invalid email or password', null, 401);
}

if ($user['status'] !== 'active') {
    send_json(false, 'Account is suspended', null, 403);
}

$driver_id = null;
if ($user['role'] === 'driver') {
    $d_stmt = $pdo->prepare('SELECT driver_id, is_online FROM drivers WHERE user_id = ? LIMIT 1');
    $d_stmt->execute([$user['user_id']]);
    $driver = $d_stmt->fetch();
    $driver_id = $driver ? (int)$driver['driver_id'] : null;
}

$_SESSION['user_id']   = (int)$user['user_id'];
$_SESSION['driver_id'] = $driver_id;
$_SESSION['role']      = $user['role'];
$_SESSION['full_name'] = $user['full_name'];

send_json(true, 'Login successful', [
    'user_id'   => (int)$user['user_id'],
    'driver_id' => $driver_id,
    'full_name' => $user['full_name'],
    'email'     => $user['email'],
    'role'      => $user['role']
]);
