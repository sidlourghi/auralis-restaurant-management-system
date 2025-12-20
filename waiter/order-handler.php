<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'waiter') {
    header("Location: /log in/unified_login.php");
    exit();
}

if (isset($_GET['update_order']) && isset($_GET['status'])) {
    $order_id = intval($_GET['update_order']);
    $status = $_GET['status'];
    
    if (in_array($status, ['pending', 'in_progress', 'ready', 'delivered', 'cancelled'])) {
        $stmt = $conn->prepare("UPDATE orders SET state = ? WHERE order_id = ?");
        $stmt->bind_param("si", $status, $order_id);
        $stmt->execute();

        if ($status == 'cancelled' || $status == 'delivered') {
            $tableResult = $conn->query("SELECT table_id FROM orders WHERE order_id = $order_id");
            if ($tableResult && $tableResult->num_rows > 0) {
                $tableRow = $tableResult->fetch_assoc();
                $table_id = $tableRow['table_id'];
                $conn->query("UPDATE restaurant_table SET status = 'available' WHERE Number = $table_id");
            }
        }

        header("Location: order-tracking.php?success=1");
        exit();
    }
}

$orders = [];
$orderResult = $conn->query("SELECT * FROM orders WHERE userID = {$_SESSION['user_id']} ORDER BY order_id DESC LIMIT 50");
while ($row = $orderResult->fetch_assoc()) {

    $items = [];
    $itemsResult = $conn->query("SELECT * FROM `order-items` WHERE order_id = {$row['order_id']}");
    while ($item = $itemsResult->fetch_assoc()) {
        $items[] = $item;
    }
    $row['items'] = $items;
    $orders[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AURALIS - Order Tracking</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="new-styles.css">
    <style>
        .orders-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .order-card {
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        
        .order-header {
            display: flex;
            justify-content: space-between;
            padding: 1rem;
            background-color: #f9f9f9;
            border-bottom: 1px solid #eee;
        }
        
        .order-id {
            font-weight: 600;
        }
        
        .order-date {
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        .order-content {
            padding: 1rem;
        }
        
        .order-items-list {
            margin-bottom: 1rem;
        }
        
        .order-item-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px dashed #eee;
        }
        
        .order-item-row:last-child {
            border-bottom: none;
        }
        
        .order-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background-color: #f9f9f9;
            border-top: 1px solid #eee;
        }
        
        .order-total {
            font-weight: 600;
        }
        
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            text-transform: capitalize;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-in_progress {
            background-color: #cce5ff;
            color: #004085;
        }
        
        .status-ready {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-delivered {
            background-color: #d1e7dd;
            color: #0f5132;
        }
        
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .status-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .status-actions select {
            padding: 0.25rem 0.5rem;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="app-container">
        <div class="sidebar">
            <div class="logo">
                <h1>AURALIS</h1>
            </div>
            <nav class="sidebar-menu">
                <a href="index.php" class="menu-item">
                    <i class="fas fa-utensils"></i>
                    <span>Take Orders</span>
                </a>
                <a href="tables.php" class="menu-item">
                    <i class="fas fa-border-all"></i>
                    <span>Tables</span>
                </a>
                <a href="order-tracking.php" class="menu-item active">
                    <i class="fas fa-clipboard-list"></i>
                    <span>Order Tracking</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-bell"></i>
                    <span>Notifications</span>
                    <?php 
                    $notifications = 3;
                    if ($notifications > 0): 
                    ?>
                    <span class="badge"><?= $notifications ?></span>
                    <?php endif; ?>
                </a>
            </nav>
            <div class="sidebar-footer">
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>

        <div class="main-content">
            <header class="dashboard-header">
                <h2>Order Tracking</h2>
                <div class="user-info">
                    <span>Welcome, <?= htmlspecialchars($_SESSION['role']) ?>!</span>
                </div>
            </header>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Order status updated successfully!
                </div>
            <?php endif; ?>

            <div class="content-wrapper">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-clipboard-list"></i> Recent Orders</h3>
                    </div>
                    <div class="card-body">
                        <?php if (count($orders) > 0): ?>
                            <div class="orders-list">
                                <?php foreach ($orders as $order): ?>
                                    <div class="order-card">
                                        <div class="order-header">
                                            <div class="order-id">Order #<?= $order['order_id'] ?></div>
                                            <div class="order-date">
                                                <?php if (isset($order['created_at'])): ?>
                                                    <?= date('M j, Y g:i A', strtotime($order['created_at'])) ?>
                                                <?php else: ?>
                                                    Recent order
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="order-content">
                                            <div class="order-items-list">
                                                <?php foreach ($order['items'] as $item): ?>
                                                    <div class="order-item-row">
                                                        <div>
                                                            <?= htmlspecialchars($item['item_name']) ?> × <?= $item['quantity'] ?>
                                                        </div>
                                                        <div>
                                                            $<?= number_format($item['item_price'] * $item['quantity'], 2) ?>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <div class="order-footer">
                                            <div class="order-total">
                                                Total: DA<?= number_format($order['price'], 2) ?>
                                            </div>
                                            <div class="status-actions">
                                                <span class="status-badge status-<?= $order['state'] ?>">
                                                    <?= str_replace('_', ' ', ucfirst($order['state'])) ?>
                                                </span>
                                                <select onchange="updateOrderStatus(this.value, <?= $order['order_id'] ?>)">
                                                    <option value="">Update Status</option>
                                                    <option value="pending" <?= $order['state'] == 'pending' ? 'disabled' : '' ?>>Pending</option>
                                                    <option value="in_progress" <?= $order['state'] == 'in_progress' ? 'disabled' : '' ?>>In Progress</option>
                                                    <option value="ready" <?= $order['state'] == 'ready' ? 'disabled' : '' ?>>Ready</option>
                                                    <option value="delivered" <?= $order['state'] == 'delivered' ? 'disabled' : '' ?>>Delivered</option>
                                                    <option value="cancelled" <?= $order['state'] == 'cancelled' ? 'disabled' : '' ?>>Cancelled</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-clipboard fa-3x"></i>
                                <p>No orders found. Start taking orders to see them here.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    function updateOrderStatus(status, orderId) {
        if (status) {
            window.location.href = `order-tracking.php?update_order=${orderId}&status=${status}`;
        }
    }
    </script>
</body>
</html>