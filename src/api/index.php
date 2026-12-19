<?php

header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];
$request = explode("/", trim($_SERVER['REQUEST_URI'] ?? '', "/"));
$resource = $request[0] ?? null;
$id = $request[1] ?? null;

require_once 'controller.php';

$result = handleRequest($method, $resource, $id);

echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);