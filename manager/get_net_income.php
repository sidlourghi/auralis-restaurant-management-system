<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'manager') {
    header('Content-Type: text/xml');
    echo '<?xml version="1.0" encoding="UTF-8"?>';
    echo '<response><error>Not logged in or unauthorized</error></response>';
    exit();
}

$period = isset($_GET['period']) ? $_GET['period'] : 'yesterday';

$validPeriods = ['yesterday', 'today', 'last7days', 'thismonth'];
if (!in_array($period, $validPeriods)) {
    $period = 'yesterday';
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "resturant";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    header('Content-Type: text/xml');
    echo '<?xml version="1.0" encoding="UTF-8"?>';
    echo '<response><error>Database connection failed</error></response>';
    exit();
}

mysqli_set_charset($conn, "utf8mb4");

function getTotalIncomeYesterday($conn)
{
    $yesterday = date('Y-m-d', strtotime('-1 day'));
    $sql = "SELECT SUM(price) as total FROM orders 
            WHERE DATE(timestamp) = '$yesterday' and state = 'delivered'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}

function getTotalIncomeToday($conn)
{
    $today = date('Y-m-d');
    $sql = "SELECT SUM(price) as total FROM orders 
            WHERE DATE(timestamp) = '$today' and state = 'delivered'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}

function getTotalIncomeLast7Days($conn)
{
    $sevenDaysAgo = date('Y-m-d', strtotime('-7 days'));
    $today = date('Y-m-d');
    $sql = "SELECT SUM(price) as total FROM orders 
            WHERE DATE(timestamp) BETWEEN '$sevenDaysAgo' AND '$today'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}

function getTotalIncomeThisMonth($conn)
{
    $firstDayOfMonth = date('Y-m-01');
    $today = date('Y-m-d');
    $sql = "SELECT SUM(price) as total FROM orders 
            WHERE DATE(timestamp) BETWEEN '$firstDayOfMonth' AND '$today'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}

function getTotalStockValue($conn)
{
    $sql = "SELECT SUM(price_total) as total_stock_value FROM stock_items";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row['total_stock_value'] ?? 0;
}

$income = 0;
switch ($period) {
    case 'today':
        $income = getTotalIncomeToday($conn);
        break;
    case 'last7days':
        $income = getTotalIncomeLast7Days($conn);
        break;
    case 'thismonth':
        $income = getTotalIncomeThisMonth($conn);
        break;
    case 'yesterday':
    default:
        $income = getTotalIncomeYesterday($conn);
        break;
}

$stockValue = getTotalStockValue($conn);
$expenses = '50000';

$netIncome = $income - ($stockValue + $expenses);

$formattedNetIncome = number_format($netIncome, 2);

header('Content-Type: text/xml');
echo '<?xml version="1.0" encoding="UTF-8"?>';
echo '<response>';
echo '<value>' . $formattedNetIncome . '</value>';
echo '<currency>DA </currency>';
echo '<gross_income>' . number_format($income, 2) . '</gross_income>';
echo '<stock_value>' . number_format($stockValue, 2) . '</stock_value>';
echo '</response>';

$conn->close();
