<?php

require_once '../config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed. Use POST.']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid or missing JSON body.']);
    exit();
}

$full_name        = trim($input['full_name']        ?? '');
$date_of_birth    = trim($input['date_of_birth']    ?? '');
$age              = intval($input['age']            ?? 0);
$gender           = trim($input['gender']           ?? '');
$email            = trim($input['email']            ?? '');
$contact_number   = trim($input['contact_number']   ?? '');
$fun_run_category = trim($input['fun_run_category'] ?? '');

$errors = [];

if (empty($full_name))
    $errors[] = 'Full name is required.';

if (empty($date_of_birth) || !strtotime($date_of_birth))
    $errors[] = 'A valid date of birth is required.';

if ($age < 5 || $age > 120)
    $errors[] = 'Age must be between 5 and 120.';

if (!in_array($gender, ['Male', 'Female', 'Other']))
    $errors[] = 'Gender must be Male, Female, or Other.';

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL))
    $errors[] = 'A valid email address is required.';

if (empty($contact_number))
    $errors[] = 'Contact number is required.';

if (!in_array($fun_run_category, ['3K', '5K', '10K']))
    $errors[] = 'Fun run category must be 3K, 5K, or 10K.';

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit();
}

$payload = [
    'full_name'        => $full_name,
    'date_of_birth'    => $date_of_birth,
    'age'              => $age,
    'gender'           => $gender,
    'email'            => $email,
    'contact_number'   => $contact_number,
    'fun_run_category' => $fun_run_category
];

$result = supabase_request('POST', SUPABASE_TABLE, $payload);

if ($result['status'] === 201) {
    http_response_code(201);
    echo json_encode([
        'success' => true,
        'message' => 'Registration successful!',
        'data'    => $result['body']
    ]);
} else {
    $body = $result['body'];
    if (isset($body['code']) && $body['code'] === '23505') {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'This email is already registered.']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Registration failed. Please try again.']);
    }
}