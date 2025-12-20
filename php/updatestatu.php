<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");


$conn = new mysqli("localhost", "root", "", "resturant");
if ($conn->connect_error) {
    die(json_encode(['error' => 'Connection failed: ' . $conn->connect_error]));
}

$data = json_decode(file_get_contents('php://input'), true) ?? [];

$required = ['name', 'phone', 'address', 'status', 'price', 'orderId'];
foreach ($required as $field) {
    if (empty($data[$field])) {
        die(json_encode(['error' => "Missing required field: $field"]));
    }
}

if (!in_array($data['status'], ['delivered', 'rejected'])) {
    die(json_encode(['error' => 'Status must be "delivered" or "rejected"']));
}

$name = $conn->real_escape_string($data['name']);
$phone = $conn->real_escape_string($data['phone']);
$address = $conn->real_escape_string($data['address']);
$status = $conn->real_escape_string($data['status']);
$price = $conn->real_escape_string($data['price']);
$orderId = (int)$data['orderId'];
$orderStatus = ($status === 'delivered') ? 'delivered' : 'cancelled';

$deliverySql = "INSERT INTO delivery (name, phone, price, address, status) 
                VALUES ('$name', '$phone', '$price', '$address', '$status')";

$orderSql = "UPDATE orders SET state = '$orderStatus' WHERE id = $orderId";

if ($conn->query($deliverySql)) {
    if ($conn->query($orderSql)) {
        echo json_encode([
            'success' => true,
            'message' => 'Status updated successfully',
            'deliveryId' => $conn->insert_id
        ]);
    } else {
        echo json_encode(['error' => 'Order update failed: ' . $conn->error]);
    }
} else {
    echo json_encode(['error' => 'Delivery update failed: ' . $conn->error]);
}

$conn->close();
?>