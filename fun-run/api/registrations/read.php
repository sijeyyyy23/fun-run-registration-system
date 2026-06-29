<?php

require_once '../config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed. Use GET.']);
    exit();
}

$endpoint = SUPABASE_TABLE
    . '?select=id,full_name,date_of_birth,age,gender,email,contact_number,fun_run_category,registration_date'
    . '&order=registration_date.desc';

$result = supabase_request('GET', $endpoint);

if ($result['status'] === 200) {
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'count'   => count($result['body']),
        'data'    => $result['body']
    ]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to retrieve registrations.']);
}