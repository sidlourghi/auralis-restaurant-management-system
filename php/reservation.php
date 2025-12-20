<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die(json_encode(['success' => false, 'message' => 'Method not allowed']));
}

$conn = new mysqli('localhost', 'root', '', 'resturant');
if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(['success' => false, 'message' => 'Database connection failed']));
}

$data = json_decode(file_get_contents('php://input'), associative: true);
if (empty($data['name']) || empty($data['email']) || empty($data['date']) || 
    empty($data['time']) || empty($data['number']) || empty($data['tableNumber'])) {
    http_response_code(400);
    die(json_encode(['success' => false, 'message' => 'Missing required fields']));
}

if ($data['number'] <= 0 || $data['tableNumber'] <= 0) {
    http_response_code(400);
    die(json_encode(['success' => false, 'message' => 'Invalid number of guests or table number']));
}

$conn->begin_transaction();

try {
    $stmt = $conn->prepare("SELECT capacity FROM restaurant_table WHERE Number = ? AND status = 'available'");
    $stmt->bind_param("i", $data['tableNumber']);
    $stmt->execute();
    $table = $stmt->get_result()->fetch_assoc();
    
    if (!$table) {
        throw new Exception('Table not available or not found');
    }
    
    if ($data['number'] > $table['capacity']) {
        throw new Exception('Table capacity exceeded');
    }

    $stmt = $conn->prepare("INSERT INTO reservation (name, email, date, time, number, request, tableNumber) 
                           VALUES (?, ?, ?, ?, ?, ?, ?)");
    $request = $data['request'] ?? '';
    $stmt->bind_param("ssssisi", $data['name'], $data['email'], $data['date'], $data['time'], 
                      $data['number'], $request, $data['tableNumber']);
    $stmt->execute();

    $stmt = $conn->prepare("UPDATE restaurant_table SET status = 'Reserved' WHERE Number = ?");
    $stmt->bind_param("i", $data['tableNumber']);
    $stmt->execute();

    $conn->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Reservation created successfully'
    ]);

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
?>