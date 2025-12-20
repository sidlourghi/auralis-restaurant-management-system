<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "resturant");

$data = json_decode(file_get_contents("php://input"), true);
$orderId = (int)$data['orderId']; 

$conn->query("DELETE FROM orders WHERE id = $orderId");

echo json_encode([
    'success' => true,
    'orderId' => $orderId
]);

$conn->close();
?>