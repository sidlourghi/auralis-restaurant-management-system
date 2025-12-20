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

$sql = "";
$params = [];
$types = "";

switch ($period) {
    case 'today':
        $date = date('Y-m-d');
        $sql = "SELECT COALESCE(SUM(price), 0) as total FROM orders WHERE DATE(timestamp) = ? and state = 'delivered'";
        $params[] = $date;
        $types = "s";
        break;
    case 'yesterday':
        $date = date('Y-m-d', strtotime('-1 day'));
        $sql = "SELECT COALESCE(SUM(price), 0) as total FROM orders WHERE DATE(timestamp) = ? and state = 'delivered'";
        $params[] = $date;
        $types = "s";
        break;
    case 'last7days':
        $startDate = date('Y-m-d', strtotime('-7 days'));
        $endDate = date('Y-m-d');
        $sql = "SELECT COALESCE(SUM(price), 0) as total FROM orders WHERE DATE(timestamp) BETWEEN ? AND ? and state = 'delivered'";
        $params[] = $startDate;
        $params[] = $endDate;
        $types = "ss";
        break;
    case 'thismonth':
        $startDate = date('Y-m-01');
        $endDate = date('Y-m-d');
        $sql = "SELECT COALESCE(SUM(price), 0) as total FROM orders WHERE DATE(timestamp) BETWEEN ? AND ? and state = 'delivered'";
        $params[] = $startDate;
        $params[] = $endDate;
        $types = "ss";
        break;
}

$income = 0;

if ($stmt = $conn->prepare($sql)) {
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $income = $row['total'];
    $stmt->close();
} else {
    header('Content-Type: application/xml');
    echo '<?xml version="1.0" encoding="UTF-8"?>';
    echo '<error>Query preparation failed</error>';
    exit();
}

$dom = new DOMDocument('1.0', 'UTF-8');
$dom->formatOutput = true;

$root = $dom->createElement('income');
$dom->appendChild($root);

$valueElement = $dom->createElement('value', number_format($income, 2));
$root->appendChild($valueElement);

$currencyElement = $dom->createElement('currency', 'DA ');
$root->appendChild($currencyElement);

$periodElement = $dom->createElement('period', $period);
$root->appendChild($periodElement);

header('Content-Type: application/xml; charset=UTF-8');
echo $dom->saveXML();

$conn->close();
