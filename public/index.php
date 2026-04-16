<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
header('Content-Type: application/json');

if ($uri === '/health') {
    echo json_encode(['status' => 'ok']);
    exit;
}

if ($uri === '/status') {
    $response = ['service' => 'appdev', 'status' => 'ok', 'connections' => []];
    try {
        $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s',
            getenv('DB_HOST'), getenv('DB_PORT'), getenv('DB_DATABASE'));
        $start = microtime(true);
        $pdo = new PDO($dsn, getenv('DB_USERNAME'), getenv('DB_PASSWORD'));
        $pdo->query('SELECT 1');
        $ms = round((microtime(true) - $start) * 1000);
        $response['connections']['db'] = ['status' => 'ok', 'latency_ms' => $ms];
    } catch (Exception $e) {
        $response['connections']['db'] = ['status' => 'error', 'message' => $e->getMessage()];
    }
    echo json_encode($response);
    exit;
}

header('Content-Type: text/plain');
echo "Service: appdev";
