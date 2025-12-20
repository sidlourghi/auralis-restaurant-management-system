<?php
session_start();
include 'db_connect.php';


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'waiter') {
    header("Location: /log in/unified_login.php");
    exit();
}


if (isset($_GET['order_id']) && isset($_GET['new_status'])) {
    $order_id = intval($_GET['order_id']);
    $new_status = $_GET['new_status'];
    
 
    if (in_array($new_status, ['delivered', 'cancelled'])) {
        $stmt = $conn->prepare("UPDATE orders SET state = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $order_id);
        $stmt->execute();
        
        header("Location: order-tracking.php?success=1");
        exit();
    }
}
$readyOrders = [];
$readyOrdersQuery = "SELECT * FROM orders WHERE state = 'ready' AND order_type = 'a_table' ORDER BY timestamp DESC";
$readyOrdersResult = $conn->query($readyOrdersQuery);
if ($readyOrdersResult) {
    while ($row = $readyOrdersResult->fetch_assoc()) {
        $readyOrders[] = $row;
    }
}

$pendingOrders = [];
$pendingOrdersQuery = "SELECT * FROM orders WHERE (state = 'pending' OR state = 'preparing') AND order_type = 'a_table' ORDER BY timestamp DESC";
$pendingOrdersResult = $conn->query($pendingOrdersQuery);
if ($pendingOrdersResult) {
    while ($row = $pendingOrdersResult->fetch_assoc()) {
        $pendingOrders[] = $row;
    }
}

$completedOrders = [];
$completedOrdersQuery = "SELECT * FROM orders WHERE (state = 'delivered' OR state = 'cancelled') AND order_type = 'a_table' ORDER BY timestamp DESC LIMIT 10";
$completedOrdersResult = $conn->query($completedOrdersQuery);
if ($completedOrdersResult) {
    while ($row = $completedOrdersResult->fetch_assoc()) {
        $completedOrders[] = $row;
    }
}

function getOrderItems($conn, $orderId) {
    $items = [];
    $query = "SELECT oi.*, oi.t_number FROM `order-items` oi WHERE oi.order_id = ?";
    $stmt = $conn->prepare($query);
    if ($stmt) {
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        $stmt->close();
    }
    return $items;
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
        .order-card {
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }
        
        .order-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 1rem;
            background-color: #f8f9fa;
            border-bottom: 1px solid #eee;
        }
        
        .order-id {
            font-weight: 600;
            color: var(--primary);
        }
        
        .order-status {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-ready {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        
        .status-pending, .status-preparing {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-delivered {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .order-details {
            padding: 1rem;
        }
        
        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .order-total {
            font-weight: 600;
            text-align: right;
            margin-top: 1rem;
            padding-top: 0.5rem;
            border-top: 1px solid #eee;
        }
        
        .order-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 1.5rem;
        }
        
        .action-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.6rem 1.2rem;
            border-radius: 30px;
            font-weight: 500;
            transition: all 0.2s ease;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
            width: 48%;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .action-btn i {
            margin-right: 0.5rem;
            font-size: 1rem;
        }
        
        .btn-delivered {
            background-color: #28a745;
            color: white;
            border: 1px solid #28a745;
        }
        
        .btn-cancelled {
            background-color: white;
            color: #dc3545;
            border: 1px solid #dc3545;
        }
        
        .btn-delivered:hover {
            background-color: #218838;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        
        .btn-cancelled:hover {
            background-color: #f8d7da;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        
        .order-section {
            margin-bottom: 2rem;
        }
        
        .order-section-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--primary);
            color: var(--secondary);
        }
        
        .order-time {
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        .empty-orders {
            padding: 2rem;
            text-align: center;
            color: #6c757d;
            background-color: #f8f9fa;
            border-radius: var(--radius);
        }
        
        .customer-info {
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }
        
        .customer-info p {
            margin: 0.3rem 0;
            font-size: 0.9rem;
        }
        
        .customer-info strong {
            display: inline-block;
            width: 80px;
            color: #555;
        }
        
        .table-number {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            background-color: var(--primary);
            color: white;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-left: 0.5rem;
        }
        
        .badge {
            display: inline-block;
            padding: 0.2rem 0.5rem;
            background-color: var(--primary);
            color: white;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-left: 0.5rem;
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
                <div class="order-section">
                    <h3 class="order-section-title">
                        <i class="fas fa-check-circle"></i> Ready for Delivery
                        <span class="badge"><?= count($readyOrders) ?></span>
                    </h3>
                    
                    <?php if (count($readyOrders) > 0): ?>
                        <?php foreach ($readyOrders as $order): ?>
                            <?php $orderItems = getOrderItems($conn, $order['id']); ?>
                            <div class="card order-card">
                                <div class="order-header">
                                    <span class="order-id">Order #<?= htmlspecialchars($order['id']) ?> 
                                        <?php if (!empty($orderItems)): ?>
                                            <span class="table-number">Table <?= htmlspecialchars($orderItems[0]['t_number'] ?? 'N/A') ?></span>
                                        <?php endif; ?>
                                    </span>
                                    <div>
                                        <span class="order-status status-ready">Ready</span>
                                        <span class="order-time"><?= date('M j, g:i a', strtotime($order['timestamp'])) ?></span>
                                    </div>
                                </div>
                                <div class="order-details">
                                    <div class="customer-info">
                                        <p><strong>Customer:</strong> <?= htmlspecialchars($order['name']) ?></p>
                                        <p><strong>Phone:</strong> <?= htmlspecialchars($order['phone']) ?></p>
                                    </div>
                                    
                                    <div class="order-items">
                                        <?php foreach ($orderItems as $item): ?>
                                            <div class="order-item">
                                                <div>
                                                    <span><?= htmlspecialchars($item['item_name']) ?></span>
                                                    <span class="item-quantity">x<?= htmlspecialchars($item['quantity']) ?></span>
                                                </div>

                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    
                                    <div class="order-total">
                                        Total: DA<?= number_format($order['price'], 2) ?>
                                    </div>
                                    
                                    <div class="order-actions">
                                        <a href="order-tracking.php?order_id=<?= $order['id'] ?>&new_status=delivered" class="action-btn btn-delivered">
                                            <i class="fas fa-check"></i> Mark Delivered
                                        </a>
                                        <a href="order-tracking.php?order_id=<?= $order['id'] ?>&new_status=cancelled" class="action-btn btn-cancelled">
                                            <i class="fas fa-times"></i> Cancel Order
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-orders">
                            <i class="fas fa-info-circle"></i> No orders ready for delivery at this time.
                        </div>
                    <?php endif; ?>
                </div>
                <div class="order-section">
                    <h3 class="order-section-title">
                        <i class="fas fa-clock"></i> In Progress
                        <span class="badge"><?= count($pendingOrders) ?></span>
                    </h3>
                    
                    <?php if (count($pendingOrders) > 0): ?>
                        <?php foreach ($pendingOrders as $order): ?>
                            <?php $orderItems = getOrderItems($conn, $order['id']); ?>
                            <div class="card order-card">
                                <div class="order-header">
                                    <span class="order-id">Order #<?= htmlspecialchars($order['id']) ?>
                                        <?php if (!empty($orderItems)): ?>
                                            <span class="table-number">Table <?= htmlspecialchars($orderItems[0]['t_number'] ?? 'N/A') ?></span>
                                        <?php endif; ?>
                                    </span>
                                    <div>
                                        <span class="order-status status-<?= htmlspecialchars($order['state']) ?>"><?= ucfirst(htmlspecialchars($order['state'])) ?></span>
                                        <span class="order-time"><?= date('M j, g:i a', strtotime($order['timestamp'])) ?></span>
                                    </div>
                                </div>
                                <div class="order-details">
                                    <div class="customer-info">
                                        <p><strong>Customer:</strong> <?= htmlspecialchars($order['name']) ?></p>
                                        <p><strong>Phone:</strong> <?= htmlspecialchars($order['phone']) ?></p>
                                    </div>
                                    
                                    <div class="order-items">
                                        <?php foreach ($orderItems as $item): ?>
                                            <div class="order-item">
                                                <div>
                                                    <span><?= htmlspecialchars($item['item_name']) ?></span>
                                                    <span class="item-quantity">x<?= htmlspecialchars($item['quantity']) ?></span>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    
                                    <div class="order-total">
                                        Total: DA<?= number_format($order['price'], 2) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-orders">
                            <i class="fas fa-info-circle"></i> No orders in progress at this time.
                        </div>
                    <?php endif; ?>
                </div>
                <div class="order-section">
                    <h3 class="order-section-title">
                        <i class="fas fa-history"></i> Recently Completed
                        <span class="badge"><?= count($completedOrders) ?></span>
                    </h3>
                    
                    <?php if (count($completedOrders) > 0): ?>
                        <?php foreach ($completedOrders as $order): ?>
                            <?php $orderItems = getOrderItems($conn, $order['id']); ?>
                            <div class="card order-card">
                                <div class="order-header">
                                    <span class="order-id">Order #<?= htmlspecialchars($order['id']) ?>
                                        <?php if (!empty($orderItems)): ?>
                                            <span class="table-number">Table <?= htmlspecialchars($orderItems[0]['t_number'] ?? 'N/A') ?></span>
                                        <?php endif; ?>
                                    </span>
                                    <div>
                                        <span class="order-status status-<?= htmlspecialchars($order['state']) ?>"><?= ucfirst(htmlspecialchars($order['state'])) ?></span>
                                        <span class="order-time"><?= date('M j, g:i a', strtotime($order['timestamp'])) ?></span>
                                    </div>
                                </div>
                                <div class="order-details">
                                    <div class="customer-info">
                                        <p><strong>Customer:</strong> <?= htmlspecialchars($order['name']) ?></p>
                                        <p><strong>Phone:</strong> <?= htmlspecialchars($order['phone']) ?></p>
                                    </div>
                                    
                                    <div class="order-items">
                                        <?php foreach ($orderItems as $item): ?>
                                            <div class="order-item">
                                                <div>
                                                    <span><?= htmlspecialchars($item['item_name']) ?></span>
                                                    <span class="item-quantity">x<?= htmlspecialchars($item['quantity']) ?></span>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    
                                    <div class="order-total">
                                        Total: DA<?= number_format($order['price'], 2) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-orders">
                            <i class="fas fa-info-circle"></i> No completed orders to show.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>