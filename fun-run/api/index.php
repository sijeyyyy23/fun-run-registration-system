<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$request_uri    = $_SERVER['REQUEST_URI'];
$request_method = $_SERVER['REQUEST_METHOD'];

$path = strtok($request_uri, '?');

if ($request_method === 'POST' && str_contains($path, 'registrations/create')) {
    require_once 'registrations/create.php';

} elseif ($request_method === 'GET' && str_contains($path, 'registrations/read')) {
    require_once 'registrations/read.php';

} else {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'API endpoint not found.']);
}