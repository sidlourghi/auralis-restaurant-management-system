<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die(json_encode(['status' => 'error', 'message' => 'Method not allowed']));
}

$conn = new mysqli('localhost', 'root', '', 'resturant');
if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(['status' => 'error', 'message' => 'Database connection failed']));
}

$data = json_decode(file_get_contents('php://input'), true);
if (empty($data['userID']) || empty($data['price']) || empty($data['paymethode']) || 
    empty($data['adress']) || empty($data['items']) || !is_array($data['items'])) {
    http_response_code(400);
    die(json_encode(['status' => 'error', 'message' => 'Invalid request data']));
}


$conn->begin_transaction();

try {
    $stmt = $conn->prepare("SELECT u.userID, c.name, c.phone FROM user u JOIN client c ON u.userID = c.userID WHERE u.userID = ?");
    $stmt->bind_param("i", $data['userID']);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    
    if (!$user) {
        throw new Exception('User not found');
    }

    $stmt = $conn->prepare("INSERT INTO orders (userID, name, phone, price, paymethode, adress, state, timestamp) 
                           VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())");
    $stmt->bind_param("issdss", $data['userID'], $user['name'], $user['phone'], $data['price'], $data['paymethode'], $data['adress']);
    $stmt->execute();
    $orderId = $conn->insert_id;

    $stmt = $conn->prepare("INSERT INTO `order-items` (order_id, item_name, quantity, item_image) 
                       VALUES (?, ?, ?, ?)");
    
    foreach ($data['items'] as $item) {
        if (empty($item['name']) || empty($item['quantity'])) {
            throw new Exception('Invalid item data');
        }
        
        $image = $item['imageUrl'] ?? '';
        $stmt->bind_param("isis", $orderId, $item['name'], $item['quantity'], $image);
        $stmt->execute();
    }

    $conn->commit();
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Order placed successfully',
        'orderId' => $orderId,
        'location' => $data['adress'],
        'timestamp' => date('Y-m-d H:i:s')
    ]);

} catch (Exception $e) {
    $conn->rollback();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?>