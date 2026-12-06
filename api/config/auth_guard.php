<?php
declare(strict_types=1);

/*
 * auth_guard.php - checks who is logged in (NFR-SEC-04).
 *
 * Usage at the top of an endpoint:
 *     $user = require_role('passenger');            // one role
 *     $user = require_role('driver', 'admin');      // any of several roles
 *
 * Sends 401 if nobody is logged in and 403 if the role is wrong
 * or the account is suspended, then stops the script.
 * Otherwise returns the logged-in user.
 */

require_once __DIR__ . '/response.php';

function require_login(): array
{
    global $pdo;

    if (empty($_SESSION['user_id'])) {
        send_json(false, 'Please log in first', null, 401);
    }

    // A suspended user must be blocked even if the session is still open.
    if (isset($pdo)) {
        $stmt = $pdo->prepare('SELECT status FROM users WHERE user_id = ? LIMIT 1');
        $stmt->execute([(int)$_SESSION['user_id']]);
        $status = $stmt->fetchColumn();
        if ($status !== 'active') {
            $_SESSION = [];
            session_destroy();
            send_json(false, 'Account is inactive or unavailable', null, 403);
        }
    }

    return [
        'user_id'   => (int)$_SESSION['user_id'],
        'driver_id' => isset($_SESSION['driver_id']) ? (int)$_SESSION['driver_id'] : null,
        'role'      => (string)$_SESSION['role'],
        'full_name' => (string)($_SESSION['full_name'] ?? ''),
    ];
}

function require_role(string ...$roles): array
{
    $user = require_login();
    if (!in_array($user['role'], $roles, true)) {
        send_json(false, 'You do not have permission for this action', null, 403);
    }
    return $user;
}

function require_method(string $method): void
{
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        send_json(false, 'Method not allowed', null, 405);
    }
}