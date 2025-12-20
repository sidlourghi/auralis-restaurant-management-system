<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

$db = new mysqli('localhost', 'root', '', 'resturant');
if ($db->connect_error) {
    http_response_code(500);
    die(json_encode(['status' => 'error', 'message' => 'Database connection failed']));
}

$data = json_decode(file_get_contents("php://input"), true);
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    die(json_encode(['status' => 'error', 'message' => 'Invalid JSON']));
}

$required = ['email', 'password', 'confirmepassword'];
foreach ($required as $field) {
    if (empty($data[$field])) {
        http_response_code(400);
        die(json_encode(['status' => 'error', 'message' => "Missing $field"]));
    }
}

$email = trim($data['email']);
$password = $data['password'];
$confirmPassword = $data['confirmepassword'];
$role = preg_match('/^delivery\./i', $email) ? 'delivery_guy' : 'client';

if ($role === 'client') {
    if (empty($data['name']) || empty($data['phone'])) {
        http_response_code(400);
        die(json_encode(['status' => 'error', 'message' => 'Name and phone required for clients']));
    }
    $name = trim($data['name']);
    $phone = trim($data['phone']);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    die(json_encode(['status' => 'error', 'message' => 'Invalid email']));
}

if (strlen($password) < 8) {
    http_response_code(400);
    die(json_encode(['status' => 'error', 'message' => 'Password too short']));
}

if ($password !== $confirmPassword) {
    http_response_code(400);
    die(json_encode(['status' => 'error', 'message' => 'Passwords do not match']));
}
$db->begin_transaction();

try {
    $stmt = $db->prepare("SELECT email FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    
    if ($stmt->get_result()->num_rows > 0) {
        throw new Exception('Email already registered');
    }
    $stmt->close();
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT INTO user (email, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $email, $hashedPassword, $role);
    $stmt->execute();
    $userId = $db->insert_id;
    $stmt->close();

    $clientId = null;
    if ($role === 'client') {
        $stmt = $db->prepare("INSERT INTO client (userID, name, phone) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $userId, $name, $phone);
        $stmt->execute();
        $clientId = $db->insert_id;
        $stmt->close();
    }

    $db->commit();

    echo json_encode([
        'status' => 'success',
        'message' => 'Registration successful',
        'userId' => $userId,
        'role' => $role,
        'clientId' => $clientId
    ]);

} catch (Exception $e) {
    $db->rollback();
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$db->close();
?>