<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'manager') {
    header("Location: /log in/unified_login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "resturant";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

mysqli_set_charset($conn, "utf8mb4");

function getManagerInfo($conn, $managerID)
{
    $sql = "SELECT 
                e.emploName, 
                u.email,
                u.role,
                (SELECT COUNT(*) FROM user WHERE role = 'manager') as restaurant_count
            FROM user u
            JOIN employee e ON u.userID = e.userID
            WHERE u.userID = ? AND u.role = 'manager'";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("i", $managerID);
    $stmt->execute();

    $result = $stmt->get_result();
    if (!$result) {
        die("Fetch failed: " . $stmt->error);
    }

    return $result->fetch_assoc();
}

$managerInfo = getManagerInfo($conn, $_SESSION['user_id']);

function getTotalStockValue($conn)
{
    $sql = "SELECT SUM(price_total) as total_stock_value FROM stock_items";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row['total_stock_value'] ?? 0;
}

function getNetIncome($conn, $period = 'yesterday')
{
    $totalIncome = 0;

    switch ($period) {
        case 'today':
            $totalIncome = getTotalIncomeToday($conn);
            break;
        case 'last7days':
            $totalIncome = getTotalIncomeLast7Days($conn);
            break;
        case 'thismonth':
            $totalIncome = getTotalIncomeThisMonth($conn);
            break;
        case 'yesterday':
        default:
            $totalIncome = getTotalIncomeYesterday($conn);
            break;
    }

    $stockValue = getTotalStockValue($conn);
    return $totalIncome - $stockValue;
}

function getEmployeeImage($employee)
{
    if (!empty($employee['image'])) {
        $imageData = base64_encode($employee['image']);
        return "data:image/jpeg;base64," . $imageData;
    } else {
        $rolePlaceholders = [
            'Chef' => 'img/profile-chef.jpg',
            'Waiter' => 'img/profile-waiter.jpg',
            'Cashier' => 'img/profile-cashier.jpg',
            'Delivery Guy' => 'img/profile-delivery.jpg',
            'Manager' => 'img/profile-manager.jpg'
        ];

        if (isset($rolePlaceholders[$employee['role']])) {
            return $rolePlaceholders[$employee['role']];
        }

        return "https://via.placeholder.com/150";
    }
}
function getRoleDisplayText($role)
{
    switch ($role) {
        case 'chef':
            return 'Chef';
        case 'waiter':
            return 'Waiter';
        case 'cashier':
            return 'Cashier';
        case 'delivery_guy':
            return 'Delivery Guy';
        case 'manager':
            return 'Manager';
        default:
            return 'Employee';
    }
}

function getRoleImage($role)
{
    $rolePlaceholders = [
        'chef' => 'img/profile-chef.jpg',
        'waiter' => 'img/profile-waiter.jpg',
        'cashier' => 'img/profile-cashier.jpg',
        'delivery_guy' => 'img/profile-delivery.jpg',
        'manager' => 'img/profile-manager.jpg'
    ];

    return $rolePlaceholders[$role] ?? "https://via.placeholder.com/150";
}

function getTotalIncomeYesterday($conn)
{
    $yesterday = date('Y-m-d', strtotime('-1 day'));
    $sql = "SELECT SUM(price) as total FROM orders 
            WHERE DATE(timestamp) = '$yesterday'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}

function getTotalIncomeToday($conn)
{
    $today = date('Y-m-d');
    $sql = "SELECT SUM(price) as total FROM orders 
            WHERE DATE(timestamp) = '$today'";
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

function getTotalOrders($conn, $period = 'yesterday')
{
    switch ($period) {
        case 'today':
            $date = date('Y-m-d');
            break;
        case 'last7days':
            $dateStart = date('Y-m-d', strtotime('-7 days'));
            $dateEnd = date('Y-m-d');
            break;
        case 'thismonth':
            $dateStart = date('Y-m-01');
            $dateEnd = date('Y-m-d');
            break;
        case 'yesterday':
        default:
            $date = date('Y-m-d', strtotime('-1 day'));
            break;
    }

    if (in_array($period, ['last7days', 'thismonth'])) {
        $sql = "SELECT COUNT(*) as total FROM orders 
                WHERE DATE(timestamp) BETWEEN '$dateStart' AND '$dateEnd'";
    } else {
        $sql = "SELECT COUNT(*) as total FROM orders 
                WHERE DATE(timestamp) = '$date'";
    }

    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}

function getAverageCheck($conn, $period = 'yesterday')
{
    switch ($period) {
        case 'today':
            $date = date('Y-m-d');
            break;
        case 'last7days':
            $dateStart = date('Y-m-d', strtotime('-7 days'));
            $dateEnd = date('Y-m-d');
            break;
        case 'thismonth':
            $dateStart = date('Y-m-01');
            $dateEnd = date('Y-m-d');
            break;
        case 'yesterday':
        default:
            $date = date('Y-m-d', strtotime('-1 day'));
            break;
    }

    if (in_array($period, ['last7days', 'thismonth'])) {
        $sql = "SELECT AVG(price) as avg_check FROM orders 
                WHERE DATE(timestamp) BETWEEN '$dateStart' AND '$dateEnd'";
    } else {
        $sql = "SELECT AVG(price) as avg_check FROM orders 
                WHERE DATE(timestamp) = '$date'";
    }

    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row['avg_check'] ?? 0;
}

function getVisitorCount($conn, $period = 'yesterday')
{
    switch ($period) {
        case 'today':
            $date = date('Y-m-d');
            break;
        case 'last7days':
            $dateStart = date('Y-m-d', strtotime('-7 days'));
            $dateEnd = date('Y-m-d');
            break;
        case 'thismonth':
            $dateStart = date('Y-m-01');
            $dateEnd = date('Y-m-d');
            break;
        case 'yesterday':
        default:
            $date = date('Y-m-d', strtotime('-1 day'));
            break;
    }

    if (in_array($period, ['last7days', 'thismonth'])) {
        $sql = "SELECT COUNT(DISTINCT userID) as visitors FROM orders 
                WHERE DATE(timestamp) BETWEEN '$dateStart' AND '$dateEnd'";
    } else {
        $sql = "SELECT COUNT(DISTINCT userID) as visitors FROM orders 
                WHERE DATE(timestamp) = '$date'";
    }

    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row['visitors'] ?? 0;
}

function getEmployees($conn)
{
    $sql = "SELECT 
                e.employeeID,
                e.emploName, 
                u.role,
                u.email, 
                e.image,
                e.salary,
                e.hireDate,
                SUBSTRING(e.emploName, 1, 1) AS initial
            FROM employee e
            INNER JOIN user u ON e.userID = u.userID
            ORDER BY u.role";

    $result = $conn->query($sql);

    if (!$result) {
        return [];
    }

    $employees = [];
    while ($row = $result->fetch_assoc()) {
        if (isset($row['image']) && !empty($row['image'])) {
            $row['image'] = base64_encode($row['image']);
        }

        $employees[] = $row;
    }

    return $employees;
}

function getRecentOrders($conn, $limit = 10)
{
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
            LIMIT $limit";

    $result = $conn->query($sql);
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    return $orders;
}

function getRestaurantInfo($conn)
{
    return [
        'name' => 'AURALIS',
        'address' => 'rue amira mokhtar,Jijel'
    ];
}

$totalIncomeYd = getTotalIncomeYesterday($conn);
$totalIncomeD = getTotalIncomeToday($conn);
$totalIncomeL7 = getTotalIncomeLast7Days($conn);
$totalIncomeMn = getTotalIncomeThisMonth($conn);
$totalOrders = getTotalOrders($conn);
$avgCheck = getAverageCheck($conn);
$visitorCount = getVisitorCount($conn);
$recentOrders = getRecentOrders($conn, 10);
$employees = getEmployees($conn);
$restaurantInfo = getRestaurantInfo($conn);

$totalOrdersYd = getTotalOrders($conn, 'yesterday');
$avgCheckYd = getAverageCheck($conn, 'yesterday');
$visitorsYd = getVisitorCount($conn, 'yesterday');
$netIncomeYd = getNetIncome($conn, 'yesterday');

$totalOrdersTd = getTotalOrders($conn, 'today');
$avgCheckTd = getAverageCheck($conn, 'today');
$visitorsTd = getVisitorCount($conn, 'today');
$netIncomeD = getNetIncome($conn, 'today');

$totalOrdersL7 = getTotalOrders($conn, 'last7days');
$avgCheckL7 = getAverageCheck($conn, 'last7days');
$visitorsL7 = getVisitorCount($conn, 'last7days');
$netIncomeL7 = getNetIncome($conn, 'last7days');

$totalOrdersMn = getTotalOrders($conn, 'thismonth');
$avgCheckMn = getAverageCheck($conn, 'thismonth');
$visitorsMn = getVisitorCount($conn, 'thismonth');
$netIncomeMn = getNetIncome($conn, 'thismonth');

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="stylemn.css">
</head>

<body>
    <div class="container">
        <div class="sidebar">
    <div class="logo">
        AURALIS
    </div>
    <div class="restaurant-info">
        <div class="restaurant-image">
            <img src="https://via.placeholder.com/60" alt="Restaurant">
        </div>
        <div class="name">- <?php echo htmlspecialchars($restaurantInfo['name']); ?> -</div>
        <div class="address"><?php echo htmlspecialchars($restaurantInfo['address']); ?></div>
    </div>

    <div class="nav-section">
        <div class="nav-section-title">MANAGE</div>
        <a href="manager.php" class="nav-item active">
            <i class="fas fa-th-large"></i> Analytics
        </a>
        <a href="dish_manager.php" class="nav-item">
            <i class="fas fa-utensils"></i> Dish Management
        </a>
        <a href="employer.php" class="nav-item">
            <i class="fas fa-users"></i> Employees
        </a>
        <a href="stock.php" class="nav-item">
            <i class="fas fa-box"></i> Inventory
        </a>
    </div>

    <div class="nav-section">
        <div class="nav-section-title">APPLICATIONS</div>
        <a href="logout.php" class="nav-item">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>

        <div class="main">
            <div class="header">
                <div class="header-right">
                    <h1 class="restaurant-title">Analytics</h1>
                    <div style="display: flex; align-items: center;">
                        <button id="refreshDashboard" class="btn btn-outline" style="margin-right: 10px;">
                            <i class="fas fa-sync-alt"></i> Refresh Page
                        </button>
                        <div class="user-profile">
                            <div class="user-avatar">
                                <?php
                                $initials = strtoupper(substr($managerInfo['emploName'], 0, 1));
                                echo $initials;
                                ?>
                            </div>
                            <div class="user-info">
                                <div class="user-name"><?php echo htmlspecialchars($managerInfo['emploName']); ?></div>
                                <div class="user-role"><?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $managerInfo['role']))); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div style="padding: 20px;">
                <div class="stats-container">
                    <div class="stat-card">
                        <div class="title">
                            Total Income
                            <select id="incomeFilter">
                                <option value="yesterday">Yesterday</option>
                                <option value="today">Today</option>
                                <option value="last7days">Last 7 Days</option>
                                <option value="thismonth">This Month</option>
                            </select>
                        </div>
                        <div class="value" id="incomeDisplay">DA <?php echo number_format($totalIncomeYd, 2); ?></div>
                    </div>
                </div>
            </div>
            <div style="padding: 10px 20px 20px 20px ;">
                <div class="stats-container">
                    <div class="stat-card">
                        <div class="title">
                            Net Income (After Expenses)
                            <select id="netIncomeFilter">
                                <option value="yesterday">Yesterday</option>
                                <option value="today">Today</option>
                                <option value="last7days">Last 7 Days</option>
                                <option value="thismonth">This Month</option>
                            </select>
                        </div>
                        <div class="value" id="netIncomeDisplay">DA <?php echo number_format($netIncomeYd, 2); ?></div>
                        <div class="subtitle">Total profit</div>
                    </div>
                    <div class="stat-card">
                        <div class="title">
                            Income Stats
                            <select id="incomeStatsFilter">
                                <option value="yesterday">Yesterday</option>
                                <option value="today">Today</option>
                                <option value="last7days">Last 7 Days</option>
                                <option value="thismonth">This Month</option>
                            </select>
                        </div>
                        <div style="display: flex; gap: 30px;">
                            <div>
                                <div class="value" style="font-size: 24px;" id="totalOrdersDisplay">0</div>
                                <div class="subtitle" style="color: #9fe88d;">Total order</div>
                            </div>
                            <div>
                                <div class="value" style="font-size: 24px;" id="avgCheckDisplay">DA 0.00</div>
                                <div class="subtitle" style="color: #ff8e72;">Avg. Check</div>
                            </div>
                            <div>
                                <div class="value" style="font-size: 24px;" id="visitorsDisplay">0</div>
                                <div class="subtitle" style="color: #7c91f9;">Avg. Visitors</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex-row" style="margin-top: 30px;">
                    <div class="flex-column">
                        <div class="section-header">
                            <h2 class="section-title">Recent Orders</h2>
                        </div>

                        <div class="compact-orders-container">
                            <?php foreach ($recentOrders as $order): ?>
                                <div class="compact-order-card">
                                    <div class="order-main-info">
                                        <div class="order-id-and-status">
                                            <span class="compact-order-id">Order <?php echo htmlspecialchars($order['id']); ?></span>
                                            <span class="compact-order-status status-<?php
                                                                                        echo strtolower(preg_replace('/\s+/', '', $order['displayStatus']));
                                                                                        ?>"><?php
                                            echo htmlspecialchars($order['displayStatus']);
                                            ?></span>
                                        </div>
                                        <div class="order-price">DA <?php echo number_format($order['amount'], 2); ?></div>
                                    </div>

                                    <div class="compact-order-details">
                                        <div class="compact-detail">
                                            <i class="fas fa-user fa-sm"></i>
                                            <span><?php echo htmlspecialchars($order['clientName']); ?></span>
                                        </div>
                                        <div class="compact-detail">
                                            <i class="fas fa-phone fa-sm"></i>
                                            <span><?php echo htmlspecialchars($order['phone']); ?></span>
                                        </div>
                                        <div class="compact-detail">
                                            <i class="fas fa-credit-card fa-sm"></i>
                                            <span><?php echo htmlspecialchars($order['paymentMethod']); ?></span>
                                        </div>
                                        <div class="compact-detail address">
                                            <i class="fas fa-map-marker-alt fa-sm"></i>
                                            <span><?php echo htmlspecialchars($order['address']); ?></span>
                                        </div>
                                    </div>

                                    <div class="compact-order-actions">
                                        <?php if ($order['displayStatus'] == 'Pending'): ?>
                                        <?php elseif ($order['displayStatus'] == 'Preparing'): ?>
                                        <?php elseif ($order['displayStatus'] == 'Ready'): ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="flex-column">
                        <div class="section-header">
                            <h2 class="section-title">Employees</h2>
                            <a href="employer.php" class="view-all">View All</a>
                        </div>

                        <div class="employees-grid">
                            <?php foreach ($employees as $employee): ?>
                                <div class="employee-card">
                                    <div class="employee-avatar">
                                        <?php
                                        if (isset($employee['image']) && !empty($employee['image'])) {
                                            echo '<img src="data:image/jpeg;base64,' . $employee['image'] . '" alt="' . htmlspecialchars($employee['emploName']) . '">';
                                        } else {
                                            $placeholder = getRoleImage($employee['role']);
                                            echo '<img src="' . htmlspecialchars($placeholder) . '" alt="' . htmlspecialchars($employee['emploName']) . '">';
                                        }
                                        ?>
                                    </div>
                                    <div class="employee-info">
                                        <h4><?php echo htmlspecialchars($employee['emploName']); ?></h4>
                                        <div class="employee-role"><?php
                                                                    echo htmlspecialchars(getRoleDisplayText($employee['role']));
                                                                    ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    checkOrdersOverflow();
                    window.addEventListener('resize', checkOrdersOverflow);
                    updateIncomeDisplay('yesterday');
                    updateIncomeStats('yesterday');


                    document.getElementById('incomeFilter').addEventListener('change', function() {
                        const period = this.value;
                        updateIncomeDisplay(period);
                    });

                    document.getElementById('incomeStatsFilter').addEventListener('change', function() {
                        const period = this.value;
                        updateIncomeStats(period);
                    });

                    document.getElementById('netIncomeFilter').addEventListener('change', function() {
                        const period = this.value;
                        updateNetIncomeDisplay(period);
                    });

                    setInterval(function() {
                        const incomeFilter = document.getElementById('incomeFilter').value;
                        const netIncomeFilter = document.getElementById('netIncomeFilter').value;
                        const incomeStatsFilter = document.getElementById('incomeStatsFilter').value;

                        updateIncomeDisplay(incomeFilter);
                        updateNetIncomeDisplay(netIncomeFilter);
                        updateIncomeStats(incomeStatsFilter);
                        updateRecentOrders();

                        console.log('Data automatically updated');
                    }, 10000); 

                    document.getElementById('refreshDashboard').addEventListener('click', function() {
                        const incomeFilter = document.getElementById('incomeFilter').value;
                        const netIncomeFilter = document.getElementById('netIncomeFilter').value;
                        const incomeStatsFilter = document.getElementById('incomeStatsFilter').value;

                        updateIncomeDisplay(incomeFilter);
                        updateNetIncomeDisplay(netIncomeFilter);
                        updateIncomeStats(incomeStatsFilter);
                        updateRecentOrders();

                        const btn = this;
                        const originalText = btn.innerHTML;
                        btn.innerHTML = '<i class="fas fa-check"></i>  DONE';
                        btn.disabled = true;

                        setTimeout(function() {
                            btn.innerHTML = originalText;
                            btn.disabled = false;
                        }, 2000);
                    });

                    function updateIncomeDisplay(period) {
                        const incomeDisplay = document.getElementById('incomeDisplay');

                        if (!incomeDisplay.dataset.updating) {
                            incomeDisplay.dataset.updating = 'true';

                            fetch('get_income.php?period=' + encodeURIComponent(period) + '&timestamp=' + new Date().getTime())
                                .then(response => {
                                    if (!response.ok) {
                                        throw new Error('Server connection failed');
                                    }
                                    return response.text();
                                })
                                .then(data => {
                                    try {
                                        const parser = new DOMParser();
                                        const xmlDoc = parser.parseFromString(data, "text/xml");

                                        const parserError = xmlDoc.querySelector('parsererror');
                                        if (parserError) {
                                            throw new Error('XML parsing error');
                                        }

                                        const errorNode = xmlDoc.querySelector('error');
                                        if (errorNode) {
                                            throw new Error(errorNode.textContent || 'Server returned an error');
                                        }

                                        const value = xmlDoc.querySelector('value').textContent;
                                        const currency = xmlDoc.querySelector('currency').textContent;

                                        incomeDisplay.innerHTML = currency + value;

                                        console.log('Income updated for period: ' + period);
                                    } catch (error) {
                                        console.error('Error processing XML:', error);
                                    }

                                    delete incomeDisplay.dataset.updating;
                                })
                                .catch(error => {
                                    console.error('Error fetching income data:', error);
                                    delete incomeDisplay.dataset.updating;
                                });
                        }
                    }

                    function updateIncomeStats(period) {
                        const totalOrdersDisplay = document.getElementById('totalOrdersDisplay');
                        const avgCheckDisplay = document.getElementById('avgCheckDisplay');
                        const visitorsDisplay = document.getElementById('visitorsDisplay');

                        if (!totalOrdersDisplay.dataset.updating) {
                            totalOrdersDisplay.dataset.updating = 'true';

                            fetch('get_income_stats.php?period=' + encodeURIComponent(period) + '&timestamp=' + new Date().getTime())
                                .then(response => {
                                    if (!response.ok) {
                                        throw new Error('Server connection failed');
                                    }
                                    return response.text();
                                })
                                .then(data => {
                                    try {
                                        const parser = new DOMParser();
                                        const xmlDoc = parser.parseFromString(data, "text/xml");

                                        const parserError = xmlDoc.querySelector('parsererror');
                                        if (parserError) {
                                            throw new Error('XML parsing error');
                                        }

                                        const errorNode = xmlDoc.querySelector('error');
                                        if (errorNode) {
                                            throw new Error(errorNode.textContent || 'Server returned an error');
                                        }

                                        const totalOrders = xmlDoc.querySelector('total_orders').textContent;
                                        const avgCheck = xmlDoc.querySelector('avg_check').textContent;
                                        const visitors = xmlDoc.querySelector('visitors').textContent;

                                        totalOrdersDisplay.innerHTML = totalOrders;
                                        avgCheckDisplay.innerHTML = 'DA ' + avgCheck;
                                        visitorsDisplay.innerHTML = visitors;

                                        console.log('Income stats updated for period: ' + period);
                                    } catch (error) {
                                        console.error('Error processing XML:', error);
                                    }

                                    delete totalOrdersDisplay.dataset.updating;
                                })
                                .catch(error => {
                                    console.error('Error fetching income stats data:', error);
                                    delete totalOrdersDisplay.dataset.updating;
                                });
                        }
                    }

                    let lastOrderId = null;

                    function updateRecentOrders() {
                        const ordersTable = document.querySelector('.orders-table');
                        if (!ordersTable) return;

                        fetch('get_recent_orders.php?timestamp=' + new Date().getTime())
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Server connection failed');
                                }
                                return response.text();
                            })
                            .then(data => {
                                try {
                                    const parser = new DOMParser();
                                    const xmlDoc = parser.parseFromString(data, "text/xml");

                                    const parserError = xmlDoc.querySelector('parsererror');
                                    if (parserError) {
                                        throw new Error('XML parsing error');
                                    }

                                    const errorNode = xmlDoc.querySelector('error');
                                    if (errorNode) {
                                        throw new Error(errorNode.textContent || 'Server returned an error');
                                    }

                                    const orders = xmlDoc.querySelectorAll('order');

                                    if (orders.length > 0) {
                                        const newestOrderId = orders[0].querySelector('id').textContent;

                                        if (lastOrderId === null || newestOrderId !== lastOrderId) {
                                            lastOrderId = newestOrderId;

                                            ordersTable.innerHTML = '';

                                            orders.forEach(order => {
                                                const id = order.querySelector('id').textContent;
                                                const status = order.querySelector('status').textContent;
                                                const displayStatus = order.querySelector('display_status').textContent;
                                                const amount = order.querySelector('amount').textContent;
                                                const clientName = order.querySelector('client_name').textContent;
                                                const phone = order.querySelector('phone').textContent;
                                                const paymentMethod = order.querySelector('payment_method').textContent;
                                                const address = order.querySelector('address').textContent;

                                                const row = document.createElement('tr');

                                                if (id === newestOrderId && lastOrderId !== null) {
                                                    row.classList.add('new-order');
                                                    setTimeout(() => {
                                                        row.classList.remove('new-order');
                                                    }, 3000);
                                                }

                                                row.innerHTML = `
                                            <td>
                                                <div class="order-id">${id}</div>
                                                <div class="order-status status-${status.toLowerCase()}">${displayStatus}</div>
                                                <div class="order-details">DA ${amount}</div>
                                                <div class="order-details">
                                                    ${clientName} • 
                                                    ${phone} •
                                                    ${paymentMethod}
                                                </div>
                                                <div class="order-details">${address}</div>
                                            </td>
                                            <td class="order-actions">
                                                <button class="action-btn">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                            </td>
                                        `;
                                                ordersTable.appendChild(row);
                                            });

                                            console.log('Recent orders updated');
                                        }
                                    }
                                } catch (error) {
                                    console.error('Error processing order data:', error);
                                }
                            })
                            .catch(error => {
                                console.error('Error fetching recent orders:', error);
                            });
                        setTimeout(checkOrdersOverflow, 100);
                    }
                });

                function checkOrdersOverflow() {
                    const ordersContainer = document.querySelector('.compact-orders-container');
                    if (ordersContainer) {
                        if (ordersContainer.scrollHeight > ordersContainer.clientHeight) {
                            ordersContainer.classList.add('has-overflow');
                        } else {
                            ordersContainer.classList.remove('has-overflow');
                        }
                    }
                }

                function updateNetIncomeDisplay(period) {
                    const netIncomeDisplay = document.getElementById('netIncomeDisplay');

                    if (!netIncomeDisplay.dataset.updating) {
                        netIncomeDisplay.dataset.updating = 'true';

                        fetch('get_net_income.php?period=' + encodeURIComponent(period) + '&timestamp=' + new Date().getTime())
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Server connection failed');
                                }
                                return response.text();
                            })
                            .then(data => {
                                try {
                                    const parser = new DOMParser();
                                    const xmlDoc = parser.parseFromString(data, "text/xml");

                                    const parserError = xmlDoc.querySelector('parsererror');
                                    if (parserError) {
                                        throw new Error('XML parsing error');
                                    }

                                    const errorNode = xmlDoc.querySelector('error');
                                    if (errorNode) {
                                        throw new Error(errorNode.textContent || 'Server returned an error');
                                    }

                                    const value = xmlDoc.querySelector('value').textContent;
                                    const currency = xmlDoc.querySelector('currency').textContent;

                                    netIncomeDisplay.innerHTML = currency + value;

                                    console.log('Net income updated for period: ' + period);
                                } catch (error) {
                                    console.error('Error processing XML:', error);
                                }

                                delete netIncomeDisplay.dataset.updating;
                            })
                            .catch(error => {
                                console.error('Error fetching net income data:', error);
                                delete netIncomeDisplay.dataset.updating;
                            });
                    }
                }
            </script>
        </div>
    </div>
</body>

</html>
