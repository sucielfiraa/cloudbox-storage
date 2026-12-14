<?php

use Illuminate\Http\Request;

header('Content-Type: application/json');

try {
    require __DIR__ . '/../vendor/autoload.php';

    $app = require __DIR__ . '/../bootstrap/app.php';

    $request = Request::capture();

    $kernel = $app->make(
        Illuminate\Contracts\Http\Kernel::class
    );

    $response = $kernel->handle($request);

    $response->send();

    $kernel->terminate($request, $response);

} catch (Throwable $e) {
    http_response_code(500);

    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
    ]);
}