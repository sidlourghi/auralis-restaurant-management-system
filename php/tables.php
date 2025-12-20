<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "resturant";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'getTables':
        getTables($conn);
        break;
    case 'updateTable':
        updateTable($conn);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

function getTables($conn) {
    $sql = "SELECT Number, status, capacity FROM restaurant_table";
    $result = $conn->query($sql);
    
    $tables = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $tables[$row['Number']] = [
                'status' => $row['status'],
                'capacity' => $row['capacity']
            ];
        }
    }
    
    echo json_encode(['success' => true, 'tables' => $tables]);
}

function updateTable($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    $tableNumber = $data['tableNumber'];
    $status = $data['status'];
    
    $stmt = $conn->prepare("UPDATE restaurant_table SET status = ? WHERE Number = ?");
    $stmt->bind_param("si", $status, $tableNumber);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }
    
    $stmt->close();
}

$conn->close();
?>