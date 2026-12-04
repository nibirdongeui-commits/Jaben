<?php
declare(strict_types=1);

// POST /passenger/rate_driver.php - FR-PAS-08
// Request: { "ride_id": 12, "score": 5, "comment": "Safe driver" }.
// Ride must be COMPLETED and not yet rated. Updates drivers.rating_avg.

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth_guard.php';

require_method('POST');
$user = require_role('passenger');

$input = get_json_input();
$ride_id = filter_var($input['ride_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$score   = filter_var($input['score'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
$comment = trim((string)($input['comment'] ?? ''));

if ($ride_id === false || $ride_id === null) {
    send_json(false, 'ride_id must be a positive number', null, 400);
}
if ($score === false || $score === null) {
    send_json(false, 'Score must be a whole number from 1 to 5', null, 400);
}
if (mb_strlen($comment) > 255) {
    send_json(false, 'Comment can be at most 255 characters', null, 400);
}

$stmt = $pdo->prepare(
    'SELECT r.status, r.driver_id, d.user_id AS driver_user_id
     FROM rides r LEFT JOIN drivers d ON d.driver_id = r.driver_id
     WHERE r.ride_id = ? AND r.passenger_id = ?'
);
$stmt->execute([$ride_id, $user['user_id']]);
$ride = $stmt->fetch();

if (!$ride) {
    send_json(false, 'Ride not found', null, 404);
}
if ($ride['status'] !== 'COMPLETED') {
    send_json(false, 'Only a completed ride can be rated', null, 409);
}

$pdo->beginTransaction();
try {
    $pdo->prepare(
        'INSERT INTO ratings (ride_id, reviewer_id, reviewee_id, score, comment) VALUES (?, ?, ?, ?, ?)'
    )->execute([$ride_id, $user['user_id'], $ride['driver_user_id'], $score, $comment === '' ? null : $comment]);
    $rating_id = (int)$pdo->lastInsertId();

    // New average = average of all ratings this driver has received.
    $avg = $pdo->prepare('SELECT AVG(score) FROM ratings WHERE reviewee_id = ?');
    $avg->execute([$ride['driver_user_id']]);
    $new_avg = round((float)$avg->fetchColumn(), 2);

    $pdo->prepare('UPDATE drivers SET rating_avg = ? WHERE driver_id = ?')
        ->execute([$new_avg, $ride['driver_id']]);
    $pdo->commit();
} catch (PDOException $e) {
    $pdo->rollBack();
    // ratings.ride_id is UNIQUE: a second rating for the same ride lands here.
    if ($e->getCode() === '23000') {
        send_json(false, 'This ride has already been rated', null, 409);
    }
    send_json(false, 'Could not save the rating', null, 500);
}

send_json(true, 'Thank you for rating', ['rating_id' => $rating_id, 'new_rating_avg' => $new_avg], 201);
