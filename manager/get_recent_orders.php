<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'manager') {
    header('Content-Type: application/xml');
    echo '<?xml version="1.0" encoding="UTF-8"?>';
    echo '<error>Not logged in or unauthorized</error>';
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "resturant";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    header('Content-Type: application/xml');
    echo '<?xml version="1.0" encoding="UTF-8"?>';
    echo '<error>Database connection failed</error>';
    exit();
}

mysqli_set_charset($conn, "utf8mb4");

$limit = isset($_GET['limit']) && is_numeric($_GET['limit']) ? (int)$_GET['limit'] : 10;
if ($limit > 20) $limit = 20;

$sql = "SELECT 
            o.id, 
            o.userID as userID, 
            o.name as clientName, 
            o.phone,
            o.timestamp, 
            o.state as status, 
            o.price as amount, 
            o.paymethode as paymentMethod,
            o.adress as address,
            CASE 
                WHEN o.state = 'pending' THEN 'Pending'
                WHEN o.state = 'preparing' THEN 'Preparing'
                WHEN o.state = 'ready' THEN 'Ready'
                WHEN o.state = 'delivered' THEN 'Delivered'
                WHEN o.state = 'cancelled' THEN 'Cancelled'
            END as displayStatus
        FROM orders o
        ORDER BY o.timestamp DESC
        LIMIT ?";

$dom = new DOMDocument('1.0', 'UTF-8');
$dom->formatOutput = true;

$root = $dom->createElement('recent_orders');
$dom->appendChild($root);

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $order = $dom->createElement('order');

        $id = $dom->createElement('id', $row['id']);
        $order->appendChild($id);

        $userID = $dom->createElement('user_id', $row['userID']);
        $order->appendChild($userID);

        $clientName = $dom->createElement('client_name', htmlspecialchars($row['clientName']));
        $order->appendChild($clientName);

        $phone = $dom->createElement('phone', htmlspecialchars($row['phone']));
        $order->appendChild($phone);

        $timestamp = $dom->createElement('timestamp', $row['timestamp']);
        $order->appendChild($timestamp);

        $status = $dom->createElement('status', $row['status']);
        $order->appendChild($status);

        $displayStatus = $dom->createElement('display_status', $row['displayStatus']);
        $order->appendChild($displayStatus);

        $amount = $dom->createElement('amount', number_format($row['amount'], 2));
        $order->appendChild($amount);

        $paymentMethod = $dom->createElement('payment_method', htmlspecialchars($row['paymentMethod']));
        $order->appendChild($paymentMethod);

        $address = $dom->createElement('address', htmlspecialchars($row['address']));
        $order->appendChild($address);

        $root->appendChild($order);
    }
    $stmt->close();
} else {
    $error = $dom->createElement('error', 'Query preparation failed');
    $root->appendChild($error);
}

header('Content-Type: application/xml; charset=UTF-8');
echo $dom->saveXML();

$conn->close();
