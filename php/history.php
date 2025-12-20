<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

$conn = new mysqli('localhost', 'root', '', 'resturant');

if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(['error' => 'Database connection failed']));
}

$conn->set_charset("utf8mb4");

$sql = "SELECT * FROM delivery";
if (!empty($_GET['search'] ?? '')) {
    $search = $conn->real_escape_string($_GET['search']);
    $sql .= " WHERE name LIKE '%$search%'";
}

if ($result = $conn->query($sql)) {
    echo json_encode($result->fetch_all(MYSQLI_ASSOC));
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch delivery history']);
}

$conn->close();
?>