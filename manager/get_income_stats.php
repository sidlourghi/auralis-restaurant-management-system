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

$allowed_periods = ['today', 'yesterday', 'last7days', 'thismonth'];
$period = isset($_GET['period']) && in_array($_GET['period'], $allowed_periods) ? $_GET['period'] : 'yesterday';

$where_clause = "";
$params = [];
$types = "";

switch ($period) {
    case 'today':
        $date = date('Y-m-d');
        $where_clause = "DATE(timestamp) = ?";
        $params[] = $date;
        $types = "s";
        break;
    case 'yesterday':
        $date = date('Y-m-d', strtotime('-1 day'));
        $where_clause = "DATE(timestamp) = ?";
        $params[] = $date;
        $types = "s";
        break;
    case 'last7days':
        $startDate = date('Y-m-d', strtotime('-7 days'));
        $endDate = date('Y-m-d');
        $where_clause = "DATE(timestamp) BETWEEN ? AND ?";
        $params[] = $startDate;
        $params[] = $endDate;
        $types = "ss";
        break;
    case 'thismonth':
        $startDate = date('Y-m-01');
        $endDate = date('Y-m-d');
        $where_clause = "DATE(timestamp) BETWEEN ? AND ?";
        $params[] = $startDate;
        $params[] = $endDate;
        $types = "ss";
        break;
}

$totalOrders = 0;
$avgCheck = 0;
$visitors = 0;

$sql = "SELECT COUNT(*) as total_orders FROM orders WHERE $where_clause AND state = 'delivered'";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $totalOrders = $row['total_orders'] ?? 0;
    $stmt->close();
}

$sql = "SELECT COALESCE(AVG(price), 0) as avg_check FROM orders WHERE $where_clause AND state = 'delivered'";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $avgCheck = $row['avg_check'] ?? 0;
    $stmt->close();
}

$sql = "SELECT COUNT(DISTINCT userID) as visitors FROM orders WHERE $where_clause";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $visitors = $row['visitors'] ?? 0;
    $stmt->close();
}

$avgVisitors = $visitors;
if ($period == 'last7days') {
    $avgVisitors = round($visitors / 7, 1);
} elseif ($period == 'thismonth') {
    $daysInMonth = date('j');
    $avgVisitors = round($visitors / $daysInMonth, 1);
}

$dom = new DOMDocument('1.0', 'UTF-8');
$dom->formatOutput = true;

$root = $dom->createElement('income_stats');
$dom->appendChild($root);

$totalOrdersElement = $dom->createElement('total_orders', (int)$totalOrders);
$root->appendChild($totalOrdersElement);

$avgCheckElement = $dom->createElement('avg_check', number_format((float)$avgCheck, 2));
$root->appendChild($avgCheckElement);

$visitorsElement = $dom->createElement('visitors', (int)$visitors);
$root->appendChild($visitorsElement);

$avgVisitorsElement = $dom->createElement('avg_visitors', $avgVisitors);
$root->appendChild($avgVisitorsElement);

$periodElement = $dom->createElement('period', $period);
$root->appendChild($periodElement);

header('Content-Type: application/xml; charset=UTF-8');
echo $dom->saveXML();

$conn->close();
