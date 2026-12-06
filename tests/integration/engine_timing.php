<?php
declare(strict_types=1);

/*
 * engine_timing.php - integration test: PHP calling the C/C++ engine (NFR-PERF-01).
 * Runs each engine program through the same run_engine() the API uses and checks
 * that one call takes under 100 ms on average, and that the answers are right.
 *
 * Run from the project folder:   php tests/integration/engine_timing.php
 * (Windows XAMPP:                 C:\xampp\php\php.exe tests\integration\engine_timing.php)
 * Build the engine first (engine/build.bat or sh engine/build.sh).
 */

require_once __DIR__ . '/../../api/config/engine.php';

const RUNS = 20;
const LIMIT_MS = 100.0;
$failed = 0;

function check(bool $ok, string $what): void
{
    global $failed;
    echo ($ok ? '  PASS  ' : '  FAIL  ') . $what . PHP_EOL;
    if (!$ok) {
        $failed++;
    }
}

function time_it(callable $call): array
{
    $times = [];
    $result = null;
    for ($i = 0; $i < RUNS; $i++) {
        $start = hrtime(true);
        $result = $call();
        $times[] = (hrtime(true) - $start) / 1e6;
    }
    sort($times);
    return [$result, array_sum($times) / count($times), $times[count($times) - 1]];
}

echo '== Fare calculator (' . RUNS . ' runs)' . PHP_EOL;
[$fare, $avg, $max] = time_it(fn() => run_engine('fare_calculator', [5, 15, 50, 22, 3.5, 1.0]));
check(($fare['estimated_fare'] ?? null) == 212.50, 'fare for 5 km / 15 min is 212.50');
check($avg < LIMIT_MS, sprintf('average %.1f ms (max %.1f ms) is under %d ms', $avg, $max, LIMIT_MS));

echo '== Driver matcher, 1,000 drivers (' . RUNS . ' runs)' . PHP_EOL;
$csv = tempnam(sys_get_temp_dir(), 'jaben_timing_');
$lines = ['driver_id,current_lat,current_lng,rating_avg'];
mt_srand(42);
for ($id = 1; $id <= 1000; $id++) {
    $lines[] = sprintf('%d,%.6f,%.6f,%.2f', $id,
        23.70 + mt_rand(0, 15000) / 100000, 90.35 + mt_rand(0, 15000) / 100000, 1 + mt_rand(0, 400) / 100);
}
file_put_contents($csv, implode("\n", $lines) . "\n");
try {
    [$match, $avg, $max] = time_it(fn() => run_engine('driver_matcher', [23.7808, 90.4071, $csv]));
} finally {
    @unlink($csv);
}
check(isset($match['matched_driver_id']), 'a driver is matched');
check($avg < LIMIT_MS, sprintf('average %.1f ms (max %.1f ms) is under %d ms', $avg, $max, LIMIT_MS));

echo '== Bad input is refused, not run in a shell' . PHP_EOL;
$bad = run_engine('fare_calculator', ['1; dir', 15, 50, 22, 3.5, 1.0]);
check(isset($bad['error']), 'argument "1; dir" gives an error');

echo PHP_EOL . ($failed === 0 ? 'All checks passed' : "$failed check(s) FAILED") . PHP_EOL;
exit($failed === 0 ? 0 : 1);
