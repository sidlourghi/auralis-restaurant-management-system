<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'resturant');

if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(['error' => 'Database connection failed']));
}

$conn->set_charset("utf8mb4");

$result = $conn->query("
    SELECT o.id, o.userID, o.name, o.phone, o.state, o.price, o.paymethode, o.adress 
    FROM orders o
    JOIN user u ON o.userID = u.userID
    WHERE o.order_type = 'delivery' and o.state = 'ready'
    ORDER BY o.id DESC
");

if (!$result) {
    http_response_code(500);
    die(json_encode(['error' => $conn->error]));
}

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = [
        'id' => (int)$row['id'],
        'customerName' => $row['name'] ?? 'Unknown',
        'phoneNumber' => $row['phone'] ?? 'N/A',
        'storeAddress' => "Rue amira mohemed",
        'userAddress' => $row['adress'] ?? 'Unknown Address',
        'distance' => rand(2, 15),
        'price' => (float)$row['price'],
        'isPaid' => strtolower($row['paymethode']) == 'credit card',
        'status' => $row['state'] ?? 'pending'
    ];
}

echo json_encode($orders);
$conn->close();
?>