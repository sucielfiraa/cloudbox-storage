<?php

header('Content-Type: application/json');

echo json_encode([
    'status' => 'success',
    'message' => 'PHP runtime berjalan!',
    'php_version' => PHP_VERSION
]);