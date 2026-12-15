<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo json_encode(['error' => 'method_not_allowed']);
    exit;
}

$configPath = dirname(__DIR__, 2) . '/config.local.php';
if (!is_file($configPath)) {
    http_response_code(503);
    echo json_encode(['error' => 'local_configuration_missing']);
    exit;
}
$config = require $configPath;
$providedToken = $_SERVER['HTTP_X_DEVICE_TOKEN'] ?? '';
if (!is_string($providedToken) || !hash_equals((string)$config['device_token'], $providedToken)) {
    http_response_code(401);
    echo json_encode(['error' => 'unauthorized']);
    exit;
}

$body = json_decode((string)file_get_contents('php://input'), true);
$value = $body['value'] ?? null;
if (!is_int($value) || $value < 0 || $value > 100) {
    http_response_code(422);
    echo json_encode(['error' => 'value_must_be_integer_between_0_and_100']);
    exit;
}

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $db = new mysqli($config['db_host'], $config['db_user'], $config['db_password'], $config['db_name']);
    $db->set_charset('utf8mb4');
    $statement = $db->prepare('INSERT INTO measurements (value) VALUES (?)');
    $statement->bind_param('i', $value);
    $statement->execute();
    http_response_code(201);
    echo json_encode(['ok' => true]);
} catch (Throwable $error) {
    error_log('measurement insert failed: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'server_error']);
}
