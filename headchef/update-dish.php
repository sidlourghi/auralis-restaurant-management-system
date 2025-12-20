<?php
header('Content-Type: application/json');


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'invalid order mathod']);
    exit;
}

$id = $_POST['dishID'] ?? null;
$name = $_POST['name'] ?? null;
$description = $_POST['description'] ?? null;

if (!$id || !$name) {
    echo json_encode(['success' => false, 'message' => 'Incomplete data']);
    exit;
}


$conn = new mysqli('localhost', 'root', '', 'resturant');

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Error connecting to data base']);
    exit;
}

$stmt = $conn->prepare("UPDATE dish SET name = ?, description = ? WHERE dishID = ?");
$stmt->bind_param("ssi", $name, $description, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update data']);
}

$stmt->close();
$conn->close();
?>