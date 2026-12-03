<?php
declare(strict_types=1);

// POST /auth/register.php - FR-AUTH-01, FR-AUTH-02 (docs/design/api-spec.md section 2)

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/response.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(false, 'Method not allowed', null, 405);
}

$input = get_json_input();
$full_name = trim((string)($input['full_name'] ?? ''));
$email     = trim((string)($input['email'] ?? ''));
$phone     = trim((string)($input['phone'] ?? ''));
$password  = (string)($input['password'] ?? '');
$role      = trim((string)($input['role'] ?? 'passenger'));

if ($full_name === '' || $email === '' || $phone === '' || strlen($password) < 6) {
    send_json(false, 'All fields are required and password must be at least 6 characters', null, 400);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    send_json(false, 'Please enter a valid email address', null, 400);
}

if (!preg_match('/^[0-9+\- ]{6,25}$/', $phone)) {
    send_json(false, 'Please enter a valid phone number', null, 400);
}

if (!in_array($role, ['passenger', 'driver'], true)) {
    send_json(false, 'Invalid account role', null, 400);
}

$license_no    = trim((string)($input['license_no'] ?? ''));
$vehicle_model = trim((string)($input['vehicle_model'] ?? ''));
$plate_number  = trim((string)($input['plate_number'] ?? ''));

if ($role === 'driver' && ($license_no === '' || $vehicle_model === '' || $plate_number === '')) {
    send_json(false, 'Driver license, vehicle model, and plate number are required', null, 400);
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        'INSERT INTO users (full_name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $full_name,
        $email,
        $phone,
        password_hash($password, PASSWORD_BCRYPT),
        $role
    ]);

    $user_id = (int)$pdo->lastInsertId();
    $driver_id = null;

    if ($role === 'driver') {
        $d_stmt = $pdo->prepare(
            'INSERT INTO drivers (user_id, license_no, vehicle_model, plate_number, is_online, current_lat, current_lng)
             VALUES (?, ?, ?, ?, 0, 23.7808875, 90.4071420)'
        );
        $d_stmt->execute([$user_id, $license_no, $vehicle_model, $plate_number]);
        $driver_id = (int)$pdo->lastInsertId();
    }

    $pdo->commit();

    send_json(true, 'Account registered successfully', [
        'user_id'   => $user_id,
        'driver_id' => $driver_id,
        'full_name' => $full_name,
        'role'      => $role
    ], 201);
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    if ($e->getCode() === '23000') {
        send_json(false, 'Email, phone, license, or plate number already exists', null, 409);
    }
    send_json(false, 'Registration failed', null, 500);
}
