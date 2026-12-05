<?php
declare(strict_types=1);

/*
 * engine.php - runs the C/C++ engine programs (docs/design/engine-design.md section 6).
 *
 * The program is started without a shell (proc_open with an argument array),
 * so no user input can reach a shell (NFR-SEC-02). The program prints one line of JSON.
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

    // The program and its arguments go to proc_open() as an array, so no shell
    // (cmd.exe or sh) is used at all: user input can't be run as a command
    // (NFR-SEC-02), and Windows quoting rules don't matter.
    $command = array_merge([$path], array_map('strval', $args));
    $pipes = [];
    $process = proc_open($command, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
    if (!is_resource($process)) {
        return ['error' => 'Could not start engine program ' . $program];
    }
    $stdout = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $exit_code = proc_close($process);
    $output = [trim((string)$stdout)];

    $result = json_decode(implode('', $output), true);
    if (!is_array($result)) {
        return ['error' => 'Engine did not return valid JSON'];
    }
    if ($exit_code !== 0 && !isset($result['error'])) {
        $result['error'] = 'Engine failed';
    }
    return $result;
}
