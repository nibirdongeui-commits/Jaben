<?php
declare(strict_types=1);

// GET /admin/dashboard_stats.php - FR-ADM-01 (docs/design/api-spec.md section 5)

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth_guard.php';

require_method('GET');
require_role('admin');

$total_users = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();

$online_drivers = (int)$pdo->query(
    'SELECT COUNT(*) FROM drivers WHERE is_online = 1'
)->fetchColumn();

// Active = matched, driver arrived or in progress (docs/design/state-trip.md).
$active_rides = (int)$pdo->query(
    "SELECT COUNT(*) FROM rides WHERE status IN ('MATCHED', 'DRIVER_ARRIVED', 'IN_PROGRESS')"
)->fetchColumn();

// Revenue = final fares of completed rides.
$total_revenue = (float)$pdo->query(
    "SELECT COALESCE(SUM(final_fare), 0) FROM rides WHERE status = 'COMPLETED'"
)->fetchColumn();

// Rides per day for the last 7 days, for the chart.
$rows = $pdo->query(
    'SELECT DATE(requested_at) AS day, COUNT(*) AS rides
     FROM rides
     WHERE requested_at >= CURDATE() - INTERVAL 6 DAY
     GROUP BY DATE(requested_at)'
)->fetchAll();
$by_day = [];
foreach ($rows as $r) {
    $by_day[$r['day']] = (int)$r['rides'];
}
$today = (string)$pdo->query('SELECT CURDATE()')->fetchColumn();  // use the database's date
$rides_per_day = [];
for ($i = 6; $i >= 0; $i--) {
    $day = date('Y-m-d', strtotime("$today -$i day"));
    $rides_per_day[] = ['date' => $day, 'count' => $by_day[$day] ?? 0];
}

send_json(true, 'Dashboard statistics', [
    'total_users'    => $total_users,
    'online_drivers' => $online_drivers,
    'active_rides'   => $active_rides,
    'total_revenue'  => round($total_revenue, 2),
    'rides_per_day'  => $rides_per_day,
]);
