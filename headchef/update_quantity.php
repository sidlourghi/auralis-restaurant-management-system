<?php
header('Content-Type: application/json');


$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "resturant";

$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Connection failed']));
}


$rawData = file_get_contents('php://input');
parse_str($rawData, $data);

$id = isset($data['id']) ? intval($data['id']) : null;
$quantity = isset($data['quantity']) ? intval($data['quantity']) : null;


if ($id === null || $quantity === null) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$sql = "UPDATE stock_items SET quantity = ?, last_updated = NOW() WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Prepare failed']);
    exit;
}

$stmt->bind_param("ii", $quantity, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Update failed']);
}

$stmt->close();
$conn->close();
?>