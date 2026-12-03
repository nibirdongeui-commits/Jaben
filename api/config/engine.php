<?php
declare(strict_types=1);

/*
 * engine.php - runs the C/C++ engine programs (docs/design/engine-design.md section 6).
 *
 * Every argument goes through escapeshellarg(), so no user input reaches
 * the shell unescaped (NFR-SEC-02). The program prints one line of JSON.
 */

function engine_program_path(string $program): string
{
    $exe = PHP_OS_FAMILY === 'Windows' ? '.exe' : '';
    return dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'engine' . DIRECTORY_SEPARATOR
         . 'bin' . DIRECTORY_SEPARATOR . $program . $exe;
}

/*
 * Runs an engine program and returns its JSON as an array.
 * On any problem the array has an "error" key instead.
 */
function run_engine(string $program, array $args): array
{
    $path = engine_program_path($program);
    if (!is_file($path)) {
        return ['error' => "Engine program $program not found. Run engine/build.bat (Windows) or engine/build.sh first."];
    }

    $cmd = escapeshellarg($path);
    foreach ($args as $arg) {
        $cmd .= ' ' . escapeshellarg((string)$arg);
    }
    if (PHP_OS_FAMILY === 'Windows') {
        // cmd.exe removes the first and last quote of a command line,
        // so the whole command gets one extra pair of quotes.
        $cmd = '"' . $cmd . '"';
    }

    $output = [];
    $exit_code = 0;
    exec($cmd, $output, $exit_code);

    $result = json_decode(implode('', $output), true);
    if (!is_array($result)) {
        return ['error' => 'Engine did not return valid JSON'];
    }
    if ($exit_code !== 0 && !isset($result['error'])) {
        $result['error'] = 'Engine failed';
    }
    return $result;
}
