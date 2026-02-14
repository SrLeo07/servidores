<?php
// Simple web importer for small SQL dumps (use only temporarily)
set_time_limit(0);
$host = 'sql211.infinityfree.com';
$user = 'if0_41153666';
$pass = 'srleo0770';
$dbname = 'if0_41153666_laravel';
// Allow `?file=` to override filename (must be inside laravel/)
$requested = isset($_GET['file']) ? basename($_GET['file']) : 'dump_full_utf8.sql';

// Candidate locations to search for the dump file
$candidates = [
    __DIR__ . DIRECTORY_SEPARATOR . $requested,
    __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'laravel' . DIRECTORY_SEPARATOR . $requested,
    __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'laravel' . DIRECTORY_SEPARATOR . 'dump_full.sql',
    __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'laravel' . DIRECTORY_SEPARATOR . 'dump.sql',
];

$dumpPath = null;
foreach ($candidates as $c) {
    if (file_exists($c)) { $dumpPath = $c; break; }
}

header('Content-Type: text/plain; charset=utf-8');
if (!file_exists($dumpPath)) {
    echo "ERROR: dump not found at $dumpPath\n";
    exit;
}

echo "Loading dump: $dumpPath\n";
$raw = file_get_contents($dumpPath);
if ($raw === false) {
    echo "ERROR: cannot read dump file\n";
    exit;
}

// Remove /*!...*/ versioned directives
$raw = preg_replace('/\/\*!.*?\*\//s', "", $raw);
// Remove single-line comments starting with --
$raw = preg_replace('/^\s*--.*$/m', "", $raw);
// Remove SET/LOCK/UNLOCK/DELIMITER/USE lines
$raw = preg_replace('/^\s*(SET|LOCK|UNLOCK|DELIMITER|USE)\b.*$/mi', "", $raw);
// Normalize newlines
$raw = str_replace("\r\n", "\n", $raw);

// Split statements by semicolon followed by newline
$parts = preg_split('/;\s*\n/', $raw);

$mysqli = new mysqli($host, $user, $pass, $dbname);
if ($mysqli->connect_errno) {
    echo "Connect failed: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error . "\n";
    exit;
}
$mysqli->set_charset('utf8mb4');

$success = 0;
$fail = 0;
$errors = [];

foreach ($parts as $part) {
    $sql = trim($part);
    if ($sql === '') continue;
    // Some CREATE/INSERT blocks may still need a trailing semicolon, ensure it's removed
    if ($mysqli->query($sql) === TRUE) {
        $success++;
    } else {
        $fail++;
        $errors[] = ['error' => $mysqli->error, 'sql' => $sql];
    }
}

echo "Import finished. Success: $success, Fail: $fail\n";
if ($fail > 0) {
    echo "Errors:\n";
    foreach ($errors as $e) {
        echo "- Error: " . $e['error'] . "\n";
        $snippet = substr($e['sql'], 0, 400);
        echo "  SQL (snippet): " . $snippet . "\n\n";
    }
}

$mysqli->close();

echo "\nIMPORTANT: delete this file after use (import_via_php.php) to avoid security risks.\n";
