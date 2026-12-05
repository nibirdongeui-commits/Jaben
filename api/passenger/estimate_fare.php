<?php
declare(strict_types=1);

// POST /passenger/estimate_fare.php
// FR-PAS-02, FR-PAS-03, FR-FARE-01,
// FR-FARE-05, FR-SURGE-03

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth_guard.php';
require_once __DIR__ . '/../config/fare.php';

require_method('POST');
require_role('passenger');

$input = get_json_input();

$pickup = read_point(
    $input,
    'pickup_lat',
    'pickup_lng'
);

$dropoff = read_point(
    $input,
    'dropoff_lat',
    'dropoff_lng'
);

// Validate geographical coordinates.
if ($pickup === null || $dropoff === null) {
    send_json(
        false,
        'Pickup and drop-off must be valid coordinates',
        null,
        400
    );
}

// Reject locations outside the service area.
if (
    !is_in_service_area($pickup[0], $pickup[1]) ||
    !is_in_service_area($dropoff[0], $dropoff[1])
) {
    send_json(
        false,
        'Pickup or destination is outside the Jaben service area.',
        null,
        400
    );
}

// Calculate fare using the C/C++ engine.
$quote = quote_fare($pdo, $pickup, $dropoff);

if (isset($quote['error'])) {
    send_json(
        false,
        $quote['error'],
        null,
        500
    );
}

send_json(true, 'Fare estimated', $quote);
