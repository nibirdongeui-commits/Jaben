
<?php
declare(strict_types=1);

// Start session and load JSON response helpers.
require_once __DIR__ . '/response.php';

// Check the HTTP request method.
function require_method(string $method): void
{
    if ($_SERVER['REQUEST_METHOD'] !== strtoupper($method)) {
        send_json(false, 'Method not allowed', null, 405);
    }
}

// Check that the user is logged in and has the required role.
function require_role(string $required_role): array
{
    global $pdo;

    if (!isset($_SESSION['user_id'], $_SESSION['role'])) {
        send_json(false, 'Please log in first', null, 401);
    }

    $user_id = (int) $_SESSION['user_id'];

    if ($user_id <= 0) {
        send_json(false, 'Invalid session', null, 401);
    }

    // Verify the account is still active.
    $stmt = $pdo->prepare(
        'SELECT user_id, role, status FROM users WHERE user_id = ? LIMIT 1'
    );
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();

    if (!$user || $user['status'] !== 'active') {
        $_SESSION = [];
        session_destroy();
        send_json(false, 'Account is inactive or unavailable', null, 403);
    }

    if ($user['role'] !== $required_role) {
        send_json(false, 'Access denied', null, 403);
    }

    return [
        'user_id' => (int) $user['user_id'],
        'role' => $user['role']
    ];
}
