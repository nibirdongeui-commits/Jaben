<?php
declare(strict_types=1);

// POST /auth/logout.php - FR-AUTH-04 (docs/design/api-spec.md section 2)

require_once __DIR__ . '/../config/response.php';

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();

send_json(true, 'Logged out successfully');
