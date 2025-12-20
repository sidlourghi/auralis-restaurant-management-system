<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die(json_encode(['success' => false, 'message' => 'Method not allowed']));
}

$conn = new mysqli('localhost', 'root', '', 'resturant');

if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(['success' => false, 'message' => 'Database connection failed']));
}

$data = json_decode(file_get_contents('php://input'), true);
if (empty($data['email']) || empty($data['password'])) {
    http_response_code(400);
    die(json_encode(['success' => false, 'message' => 'Email and password are required']));
}


$stmt = $conn->prepare("SELECT userID, password, role FROM user WHERE email = ?");
$stmt->bind_param("s", $data['email']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(401);
    die(json_encode(['success' => false, 'message' => 'Invalid credentials']));
}

$user = $result->fetch_assoc();

if (password_verify($data['password'], $user['password']) || $data['password'] === $user['password']) {
    echo json_encode([
        'success' => true,
        'message' => 'Login successful',
        'userID' => (int)$user['userID'],
        'role' => $user['role']
    ]);
} else {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
}

$conn->close();
?>