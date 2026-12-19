<?php

header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];
$request = explode("/", trim($_SERVER['REQUEST_URI'] ?? '', "/"));
$resource = $request[0] ?? null;
$id = $request[1] ?? null;

$input = null;
if (in_array($method, ['POST', 'PUT', 'PATCH'], true)) {
    $raw = file_get_contents('php://input');
    if ($raw !== '' && $raw !== false) {
        $decoded = json_decode($raw, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            $input = $decoded;
        }
    }
}


require_once 'controller.php';

$result = handleRequest($method, $resource, $id, $input);

echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);