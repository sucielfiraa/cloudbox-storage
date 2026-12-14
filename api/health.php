<?php

header('Content-Type: application/json');

try {
    require __DIR__ . '/../vendor/autoload.php';

    $app = require __DIR__ . '/../bootstrap/app.php';

    echo json_encode([
        'status' => 'success',
        'message' => 'Laravel bootstrap berhasil',
        'laravel' => $app->version(),
    ]);
} catch (Throwable $e) {
    http_response_code(500);

    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
    ]);
}