<?php
declare(strict_types=1);

// GET/POST /admin/fare_rules.php - CR-01 (change request, Day 4): admin can change the fare rates.
// GET  -> the current rates (newest row of fare_rules) and the last 5 changes.
// POST -> { "base_fare": 50, "per_km_rate": 22, "per_min_rate": 3.5, "surge_multiplier": 1.0 }
//         adds a NEW row, so the old rates stay as history. The next estimate uses the new rates.
// Limits match the engine's checks (engine/src/fare.h): surge 1.0 to 5.0 (FR-SURGE-01), no negative rates.

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth_guard.php';

$admin = require_role('admin');

const FARE_LIMITS = [
    'base_fare'        => [0.0, 1000.0],
    'per_km_rate'      => [0.0, 500.0],
    'per_min_rate'     => [0.0, 100.0],
    'surge_multiplier' => [1.0, 5.0],
];

function fare_rule_rows(PDO $pdo, int $limit): array
{
    $rows = $pdo->query(
        'SELECT rule_id, base_fare, per_km_rate, per_min_rate, surge_multiplier, updated_at
         FROM fare_rules ORDER BY rule_id DESC LIMIT ' . $limit
    )->fetchAll();
    return array_map(fn($r) => [
        'rule_id'          => (int)$r['rule_id'],
        'base_fare'        => (float)$r['base_fare'],
        'per_km_rate'      => (float)$r['per_km_rate'],
        'per_min_rate'     => (float)$r['per_min_rate'],
        'surge_multiplier' => (float)$r['surge_multiplier'],
        'updated_at'       => $r['updated_at'],
    ], $rows);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $history = fare_rule_rows($pdo, 5);
    send_json(true, 'Fare rules', ['current' => $history[0] ?? null, 'history' => $history]);
}

require_method('POST');
$input = get_json_input();
$values = [];
foreach (FARE_LIMITS as $field => [$min, $max]) {
    $raw = $input[$field] ?? null;
    if (!is_int($raw) && !is_float($raw) && !(is_string($raw) && is_numeric($raw))) {
        send_json(false, "$field must be a number", null, 400);
    }
    $value = round((float)$raw, 2);
    if ($value < $min || $value > $max) {
        send_json(false, sprintf('%s must be between %s and %s', $field, $min, $max), null, 400);
    }
    $values[$field] = $value;
}

$pdo->prepare(
    'INSERT INTO fare_rules (base_fare, per_km_rate, per_min_rate, surge_multiplier) VALUES (?, ?, ?, ?)'
)->execute([$values['base_fare'], $values['per_km_rate'], $values['per_min_rate'], $values['surge_multiplier']]);

$history = fare_rule_rows($pdo, 5);
send_json(true, 'Fare rates updated', ['current' => $history[0], 'history' => $history], 201);
