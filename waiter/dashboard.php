<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'waiter') {
    header("Location: /log in/unified_login.php");
    exit();
}

$menu = [];
$menuResult = $conn->query("SELECT * FROM dish");
while ($row = $menuResult->fetch_assoc()) {
    $menu[] = $row;
}

$tables = [];
$tablesResult = $conn->query("SELECT * FROM restaurant_table");
while ($row = $tablesResult->fetch_assoc()) {
    $tables[] = $row;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_order'])) {
    $table = $_POST['table'];
    $items = $_POST['items'];
    

    $customerName = $_POST['customer_name'];
    $customerPhone = $_POST['customer_phone'];
    $paymentMethod = $_POST['payment_method'];
    $address = $_POST['address'];
    
    $orderType = 'a_table';
    

    $stmt = $conn->prepare("INSERT INTO orders (userID, name, phone, price, paymethode, adress, order_type, state) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
    $total = str_replace(',', '.', $_POST['total']);
    $stmt->bind_param("issdsss", $_SESSION['user_id'], $customerName, $customerPhone, $_POST['total'], $paymentMethod, $address, $orderType);
    $stmt->execute();
    $orderId = $conn->insert_id;

    foreach ($items as $itemId => $quantity) {
        if ($quantity > 0) {
            $dishResult = $conn->query("SELECT * FROM dish WHERE dishID = $itemId");
            $dish = $dishResult->fetch_assoc();
            
            $stmt = $conn->prepare("INSERT INTO `order-items` (order_id, t_number, item_name, quantity) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iisi", $orderId, $table, $dish['name'], $quantity);
            $stmt->execute();
        }
    }

    if ($orderType === 'a_table') {
        $conn->query("UPDATE restaurant_table SET status = 'occupied' WHERE Number = $table");
    }

    header("Location: index.php?success=1");
    exit();
}

$categories = [];
$categoryResult = $conn->query("SELECT DISTINCT category FROM dish");
while ($row = $categoryResult->fetch_assoc()) {
    $categories[] = $row['category'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AURALIS - Take Orders</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="new-styles.css">
    <style>
        /* Additional styles for the redesigned dashboard */
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            overflow: hidden;
            position: relative;
        }
        
        .step-indicator::before {
            content: '';
            position: absolute;
            height: 3px;
            background: var(--primary-light);
            top: 50%;
            transform: translateY(-50%);
            left: 0;
            width: 100%;
            z-index: 1;
        }
        
        .step {
            flex: 1;
            text-align: center;
            padding: 16px 10px;
            position: relative;
            z-index: 2;
            background: white;
            font-weight: 500;
            color: #888;
            transition: all 0.3s ease;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        
        .step::before {
            content: '';
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #f0f0f0;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            position: relative;
            z-index: 3;
            border: 2px solid transparent;
        }
        
        .step::after {
            content: attr(data-number);
            position: absolute;
            top: 16px;
            font-size: 14px;
            font-weight: bold;
            z-index: 4;
        }
        
        .step.active {
            color: var(--primary);
        }
        
        .step.active::before {
            background: var(--primary-light);
            border-color: var(--primary);
        }
        
        .step.completed::before {
            background: var(--primary);
            color: white;
        }
        
        .step.completed::after {
            content: '✓';
            color: white;
        }
        
        .form-step {
            display: none;
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s ease;
        }
        
        .form-step.active {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Improved form styling */
        .form-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            padding: 24px;
            margin-bottom: 24px;
        }
        
        .form-card-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 16px;
            color: var(--dark);
            display: flex;
            align-items: center;
        }
        
        .form-card-title i {
            margin-right: 10px;
            color: var(--primary);
        }
        
        .table-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 16px;
            margin-top: 16px;
        }
        
        .table-option {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #f8f8f8;
            height: 110px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 2px solid transparent;
            position: relative;
        }
        
        .table-option.available {
            background: rgba(46, 204, 113, 0.1);
            border-color: transparent;
        }
        
        .table-option.available:hover {
            background: rgba(46, 204, 113, 0.2);
        }
        
        .table-option.occupied {
            background: rgba(231, 76, 60, 0.05);
            border-color: transparent;
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        .table-option.selected {
            border-color: var(--primary);
            background: rgba(255, 107, 107, 0.1);
        }
        
        .table-number {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 6px;
        }
        
        .table-status {
            font-size: 12px;
            padding: 3px 10px;
            border-radius: 12px;
            font-weight: 500;
        }
        
        .table-option.available .table-status {
            background: rgba(46, 204, 113, 0.2);
            color: #16a085;
        }
        
        .table-option.occupied .table-status {
            background: rgba(231, 76, 60, 0.2);
            color: #c0392b;
        }
        .table-option {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #f8f8f8;
            height: 110px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            position: relative;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .table-option.available {
            background: rgba(46, 204, 113, 0.1);
            border-color: transparent;
        }
        
        .table-option.available:hover {
            background: rgba(46, 204, 113, 0.2);
            transform: translateY(-8px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.08);
        }
        .table-option.occupied {
            background: rgba(231, 76, 60, 0.05);
            border-color: transparent;
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        .table-option.occupied:hover {
            opacity: 0.75;
            transform: translateY(-3px);
            box-shadow: 0 5px 10px rgba(231, 76, 60, 0.08);
        }
        
        .table-option.reserved {
            background: rgba(241, 196, 15, 0.05);
            border-color: transparent;
            opacity: 0.8;
            cursor: not-allowed;
        }
        
        .table-option.reserved:hover {
            opacity: 0.9;
            transform: translateY(-3px);
            box-shadow: 0 5px 10px rgba(241, 196, 15, 0.1);
        }
        
        .table-option.selected {
            border-color: var(--primary);
            background: rgba(255, 107, 107, 0.1);
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(255, 107, 107, 0.15);
        }
        
        .form-section {
            margin-bottom: 24px;
        }
        
        .form-section-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 16px;
            color: var(--dark);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 16px;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
        
        .form-control {
            background: #f9f9f9;
            border: 1px solid #eaeaea;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 15px;
            transition: all 0.2s ease;
            width: 100%;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.1);
        }
        
        /* Improved menu items styling */
        .category-tabs {
            display: flex;
            padding: 6px;
            background: #f8f8f8;
            border-radius: 12px;
            margin-bottom: 24px;
            overflow-x: auto;
            scrollbar-width: thin;
            scrollbar-color: var(--primary) #eee;
        }
        
        .category-tab {
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
            transition: all 0.2s ease;
            margin-right: 8px;
            background: transparent;
            color: #666;
            border: none;
            cursor: pointer;
        }
        
        .category-tab:hover {
            background: rgba(255, 107, 107, 0.1);
            color: var(--primary);
        }
        
        .category-tab.active {
            background: var(--primary);
            color: white;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 16px;
            margin-top: 20px;
        }
        
        .menu-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.04);
            overflow: hidden;
            transition: all 0.2s ease;
            border: 1px solid #f0f0f0;
        }
        
        .menu-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.08);
        }
        
        .menu-card-image {
            height: 140px;
            position: relative;
            overflow: hidden;
            background: #f8f8f8;
        }
        
        .menu-card-content {
            padding: 16px;
        }
        
        .menu-title {
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--dark);
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .menu-price {
            color: var(--primary);
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 12px;
        }
        
        .quantity-control {
            display: flex;
            align-items: center;
            background: #f9f9f9;
            border-radius: 8px;
            overflow: hidden;
            height: 38px;
        }
        
        .quantity-btn {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: none;
            font-size: 16px;
            color: #666;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .quantity-btn:hover {
            background: rgba(255, 107, 107, 0.1);
            color: var(--primary);
        }
        
        .quantity-input {
            width: calc(100% - 76px);
            height: 38px;
            border: none;
            background: transparent;
            text-align: center;
            font-weight: 500;
            font-size: 15px;
        }
        
        /* Review section styling */
        .order-summary {
            background: #f9f9f9;
            border-radius: 12px;
            padding: 20px;
            margin-top: 20px;
        }
        
        .summary-header {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 16px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px dashed #eee;
        }
        
        .summary-item:last-child {
            border-bottom: none;
        }
        
        .item-details {
            display: flex;
            flex-direction: column;
        }
        
        .item-name {
            font-weight: 500;
            margin-bottom: 4px;
        }
        
        .item-price {
            font-size: 13px;
            color: #888;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 16px 0;
            margin-top: 10px;
            border-top: 2px solid #eee;
        }
        
        .total-label {
            font-weight: 600;
            font-size: 16px;
        }
        
        .total-value {
            font-weight: 700;
            font-size: 18px;
            color: var(--primary);
        }
        
        .no-items {
            text-align: center;
            padding: 30px 0;
            color: #888;
            font-style: italic;
        }
        
        .form-step-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 24px;
        }
        
        .btn-back {
            background: #f0f0f0;
            color: #666;
            border: none;
            border-radius: 8px;
            padding: 12px 20px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
        }
        
        .btn-back i {
            margin-right: 8px;
        }
        
        .btn-back:hover {
            background: #e5e5e5;
        }
        
        .btn-next {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 24px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
        }
        
        .btn-next i {
            margin-left: 8px;
        }
        
        .btn-next:hover {
            background: var(--primary-dark);
        }
        
        .btn-next:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        
        .btn-submit {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 14px 24px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-top: 20px;
        }
        
        .btn-submit i {
            margin-right: 10px;
        }
        
        .btn-submit:hover {
            background: var(--primary-dark);
        }
        
        /* Success alert */
        .alert {
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .alert-success {
            background-color: rgba(46, 204, 113, 0.15);
            border-left: 4px solid var(--success);
        }
        
        .alert i {
            font-size: 20px;
            margin-right: 12px;
            color: var(--success);
        }
        
        /* Customer info review */
        .customer-info-summary {
            background: white;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 20px;
        }
        
        .info-group {
            display: flex;
            margin-bottom: 12px;
        }
        
        .info-label {
            width: 120px;
            font-weight: 500;
            color: #666;
        }
        
        .info-value {
            flex: 1;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">
                <h1>AURALIS</h1>
            </div>
            <nav class="sidebar-menu">
                <a href="index.php" class="menu-item active">
                    <i class="fas fa-utensils"></i>
                    <span>Take Orders</span>
                </a>
                <a href="tables.php" class="menu-item">
                    <i class="fas fa-border-all"></i>
                    <span>Tables</span>
                </a>
                <a href="order-tracking.php" class="menu-item">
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

        <!-- Main Content -->
        <div class="main-content">
            <header class="dashboard-header">
                <h2><i class="fas fa-clipboard-check"></i> Take Orders</h2>
                <div class="user-info">
                <span>Welcome, <?= htmlspecialchars($_SESSION['role']) ?>!</span>
                </div>
            </header>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Order successfully sent to kitchen!
                </div>
            <?php endif; ?>

            <div class="content-wrapper">
                <form method="POST" id="orderForm">
                    <ul class="step-indicator">
                        <li class="step active" id="step-1" data-number="1">Select Table</li>
                        <li class="step" id="step-2" data-number="2">Customer Info</li>
                        <li class="step" id="step-3" data-number="3">Menu Items</li>
                        <li class="step" id="step-4" data-number="4">Review Order</li>
                    </ul>
                    
                    <!-- Step 1: Select Table -->
                    <div class="form-step active" id="step-1-content">
                        <div class="form-card">
                            <h3 class="form-card-title">
                                <i class="fas fa-border-all"></i> Available Tables
                            </h3>
                            <p>Select a table to begin the order process</p>
                            
                            <div class="table-grid">
                                <?php foreach ($tables as $table): ?>
                                <div class="table-option <?= $table['status'] ?>" 
                                     data-table="<?= $table['Number'] ?>"
                                     <?= $table['status'] !== 'available' ? 'disabled' : '' ?>>
                                    <span class="table-number"><?= $table['Number'] ?></span>
                                    <span class="table-status"><?= ucfirst($table['status']) ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <input type="hidden" name="table" id="selected-table-input" value="">
                            
                            <div class="form-step-buttons">
                                <div></div> <!-- Empty div for spacing -->
                                <button type="button" class="btn-next" id="next-to-step-2" disabled>
                                    Continue <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Step 2: Customer Information -->
                    <div class="form-step" id="step-2-content">
                        <div class="form-card">
                            <h3 class="form-card-title">
                                <i class="fas fa-user"></i> Customer Information
                            </h3>
                            <p>Enter customer details for this order</p>
                            
                            <div class="form-section">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="customer_name">Customer Name</label>
                                        <input type="text" name="customer_name" id="customer_name" class="form-control" placeholder="Enter customer name" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="customer_phone">Phone Number</label>
                                        <input type="text" name="customer_phone" id="customer_phone" class="form-control" placeholder="Enter phone number" required>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="payment_method">Payment Method</label>
                                    <select name="payment_method" id="payment_method" class="form-control" required>
                                        <option value="">Select payment method</option>
                                        <option value="Credit_Card">Credit Card</option>
                                        <option value="Debit_Card">Debit Card</option>
                                        <option value="Cash">Cash</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="address">Additional Notes (Optional)</label>
                                    <textarea name="address" id="address" class="form-control" placeholder="Any special requests or information"></textarea>
                                </div>
                            </div>
                            
                            <div class="form-step-buttons">
                                <button type="button" class="btn-back" id="back-to-step-1">
                                    <i class="fas fa-arrow-left"></i> Back
                                </button>
                                <button type="button" class="btn-next" id="next-to-step-3">
                                    Continue <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Step 3: Menu Selection -->
                    <div class="form-step" id="step-3-content">
                        <div class="form-card">
                            <h3 class="form-card-title">
                                <i class="fas fa-utensils"></i> Select Menu Items
                            </h3>
                            <p>Choose items and quantities for this order</p>
                            
                            <div class="category-tabs">
                                <?php foreach ($categories as $index => $category): ?>
                                <button type="button" class="category-tab <?= $index === 0 ? 'active' : '' ?>" 
                                        onclick="filterCategory('<?= $category ?>')" data-category="<?= $category ?>">
                                    <?= ucfirst($category) ?>
                                </button>
                                <?php endforeach; ?>
                            </div>
                            
                            <div class="menu-grid">
                                <?php foreach ($menu as $item): ?>
                                <div class="menu-card" data-category="<?= $item['category'] ?>">
                                    <div class="menu-card-image">
                                        <?php if (!empty($item['image_url'])): ?>
                                        <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                                        <?php else: ?>
                                        <div class="placeholder-image">
                                            <i class="fas fa-utensils"></i>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="menu-card-content">
                                        <h4 class="menu-title"><?= htmlspecialchars($item['name']) ?></h4>
                                        <div class="menu-price">DA<?= number_format($item['price'], 2) ?></div>
                                        <div class="quantity-control">
                                            <button type="button" class="quantity-btn" onclick="decrementQuantity(<?= $item['dishID'] ?>)">-</button>
                                            <input type="number" id="item-<?= $item['dishID'] ?>" name="items[<?= $item['dishID'] ?>]" 
                                                min="0" value="0" class="quantity-input" onchange="updateOrderSummary()">
                                            <button type="button" class="quantity-btn" onclick="incrementQuantity(<?= $item['dishID'] ?>)">+</button>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <div id="order-summary" class="order-summary" style="display: none;">
                                <h4 class="summary-header">Current Order</h4>
                                <div id="selected-items-container">
                                    <!-- Selected items will appear here -->
                                </div>
                                <div class="total-row">
                                    <div class="total-label">Total:</div>
                                    <div class="total-value" id="summary-total">DA0.00</div>
                                </div>
                            </div>
                            
                            <div class="form-step-buttons">
                                <button type="button" class="btn-back" id="back-to-step-2">
                                    <i class="fas fa-arrow-left"></i> Back
                                </button>
                                <button type="button" class="btn-next" id="next-to-step-4">
                                    Review Order <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Step 4: Review & Submit -->
                    <div class="form-step" id="step-4-content">
                        <div class="form-card">
                            <h3 class="form-card-title">
                                <i class="fas fa-clipboard-check"></i> Review Your Order
                            </h3>
                            <p>Please verify all order details before submitting</p>
                            
                            <div class="customer-info-summary">
                                <h4 class="summary-header">Order Details</h4>
                                <div class="info-group">
                                    <div class="info-label">Table:</div>
                                    <div class="info-value" id="review-table">-</div>
                                </div>
                                <div class="info-group">
                                    <div class="info-label">Customer:</div>
                                    <div class="info-value" id="review-customer">-</div>
                                </div>
                                <div class="info-group">
                                    <div class="info-label">Phone:</div>
                                    <div class="info-value" id="review-phone">-</div>
                                </div>
                                <div class="info-group">
                                    <div class="info-label">Payment:</div>
                                    <div class="info-value" id="review-payment">-</div>
                                </div>
                                <div class="info-group">
                                    <div class="info-label">Notes:</div>
                                    <div class="info-value" id="review-notes">-</div>
                                </div>
                            </div>
                            
                            <div class="order-summary">
                                <h4 class="summary-header">Order Items</h4>
                                <div id="order-items-container">
                                    <div class="no-items">No items added</div>
                                </div>


                                <div class="total-row">
                                    <div class="total-label">Total:</div>
                                    <div class="total-value" id="total-value">DA0.00</div>
                                    <input type="hidden" id="total-input" name="total" value="0">
                                </div>
                            </div>
                            
                            <div class="form-step-buttons">
                                <button type="button" class="btn-back" id="back-to-step-3">
                                    <i class="fas fa-arrow-left"></i> Back
                                </button>
                                <button type="submit" name="submit_order" class="btn-submit" id="submit-order">
                                    <i class="fas fa-paper-plane"></i> Send Order to Kitchen
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const firstCategory = document.querySelector('.category-tab').dataset.category;
        filterCategory(firstCategory);
        setupFormNavigation();
        updateOrderSummary();
    });

    function setupFormNavigation() {

        document.querySelectorAll('.table-option.available').forEach(function(tableEl) {
            tableEl.addEventListener('click', function() {
                document.querySelectorAll('.table-option').forEach(function(el) {
                    el.classList.remove('selected');
                });
                this.classList.add('selected');
                document.getElementById('selected-table-input').value = this.dataset.table;
                document.getElementById('next-to-step-2').disabled = false;
            });
        });
        

        document.getElementById('next-to-step-2').addEventListener('click', function() {
            goToStep(2);
        });
        
        document.getElementById('back-to-step-1').addEventListener('click', function() {
            goToStep(1);
        });
        
        document.getElementById('next-to-step-3').addEventListener('click', function() {
            if (validateCustomerInfo()) {
                goToStep(3);
            }
        });
        
        document.getElementById('back-to-step-2').addEventListener('click', function() {
            goToStep(2);
        });
        
        document.getElementById('next-to-step-4').addEventListener('click', function() {
            if (validateMenuItems()) {
                updateReviewInfo();
                goToStep(4);
            }
        });
        
        document.getElementById('back-to-step-3').addEventListener('click', function() {
            goToStep(3);
        });
    }
    
    function validateCustomerInfo() {
        const name = document.getElementById('customer_name').value.trim();
        const phone = document.getElementById('customer_phone').value.trim();
        const payment = document.getElementById('payment_method').value;
        
        if (name === '') {
            alert('Please enter customer name');
            return false;
        }
        
        if (phone === '') {
            alert('Please enter customer phone number');
            return false;
        }
        
        if (payment === '') {
            alert('Please select a payment method');
            return false;
        }
        
        return true;
    }
    
    function validateMenuItems() {
        let hasItems = false;
        
        document.querySelectorAll('.quantity-input').forEach(function(input) {
            if (parseInt(input.value) > 0) {
                hasItems = true;
            }
        });
        
        if (!hasItems) {
            alert('Please select at least one menu item');
            return false;
        }
        
        return true;
    }
    
    function updateReviewInfo() {
        const tableNum = document.getElementById('selected-table-input').value;
        document.getElementById('review-table').textContent = tableNum;
        document.getElementById('review-customer').textContent = document.getElementById('customer_name').value;
        document.getElementById('review-phone').textContent = document.getElementById('customer_phone').value;
        document.getElementById('review-payment').textContent = document.getElementById('payment_method').options[document.getElementById('payment_method').selectedIndex].text;
        document.getElementById('review-notes').textContent = document.getElementById('address').value || 'None';
        updateOrderItemsReview();
    }
    
    function updateOrderItemsReview() {
        const container = document.getElementById('order-items-container');
        const items = [];
        let total = 0;
        
        document.querySelectorAll('.quantity-input').forEach(function(input) {
            const quantity = parseInt(input.value);
            if (quantity > 0) {
                const itemId = input.id.replace('item-', '');
                const menuCard = input.closest('.menu-card');
                const name = menuCard.querySelector('.menu-title').textContent;
                const priceText = menuCard.querySelector('.menu-price').textContent.replace('DA', '').trim();
const price = parseFloat(priceText.replace(',', ''));
                
                items.push({
                    id: itemId,
                    name: name,
                    price: price,
                    quantity: quantity,
                    total: price * quantity
                });
                
                total += price * quantity;
            }
        });
        
        if (items.length > 0) {
            let html = '';
            items.forEach(item => {
                html += `
                    <div class="summary-item">
                        <div class="item-details">
                            <span class="item-name">${item.name}</span>
                            <span class="item-price">DA${item.price.toFixed(2)} × ${item.quantity}</span>
                        </div>
                        <span class="item-total">DA${item.total.toFixed(2)}</span>
                    </div>
                `;
            });
            container.innerHTML = html;
        } else {
            container.innerHTML = '<div class="no-items">No items added to this order</div>';
        }
        
        document.getElementById('total-value').textContent = 'DA' + total.toFixed(2);
        document.getElementById('total-input').value = total.toFixed(2);
    }
    
    function goToStep(step) {
        document.querySelectorAll('.form-step').forEach(function(el) {
            el.classList.remove('active');
        });
        document.querySelectorAll('.step').forEach(function(el) {
            el.classList.remove('active', 'completed');
        });
        for (let i = 1; i <= 4; i++) {
            const stepEl = document.getElementById('step-' + i);
            if (i < step) {
                stepEl.classList.add('completed');
            } else if (i === step) {
                stepEl.classList.add('active');
            }
        }
        
        document.getElementById('step-' + step + '-content').classList.add('active');
    }

    function filterCategory(category) {

        document.querySelectorAll('.category-tab').forEach(tab => {
            tab.classList.remove('active');
            if (tab.dataset.category === category) {
                tab.classList.add('active');
            }
        });

        document.querySelectorAll('.menu-card').forEach(card => {
            if (card.dataset.category === category) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }

    function incrementQuantity(itemId) {
        const input = document.getElementById('item-' + itemId);
        input.value = parseInt(input.value) + 1;
        updateOrderSummary();
    }

    function decrementQuantity(itemId) {
        const input = document.getElementById('item-' + itemId);
        if (parseInt(input.value) > 0) {
            input.value = parseInt(input.value) - 1;
            updateOrderSummary();
        }
    }

    function updateOrderSummary() {
        const container = document.getElementById('selected-items-container');
        const summaryElement = document.getElementById('order-summary');
        const items = [];
        let total = 0;
        
        document.querySelectorAll('.quantity-input').forEach(function(input) {
            const quantity = parseInt(input.value);
            if (quantity > 0) {
                const itemId = input.id.replace('item-', '');
                const menuCard = input.closest('.menu-card');
                const name = menuCard.querySelector('.menu-title').textContent;
                const priceText = menuCard.querySelector('.menu-price').textContent.replace('DA', '');
                const price = parseFloat(priceText.replace(',', ''));
                
                items.push({
                    id: itemId,
                    name: name,
                    price: price,
                    quantity: quantity,
                    total: price * quantity
                });
                
                total += price * quantity;
            }
        });
        
        if (items.length > 0) {
            summaryElement.style.display = 'block';
            
            let html = '';
            items.forEach(item => {
                html += `
                    <div class="summary-item">
                        <div class="item-details">
                            <span class="item-name">${item.name}</span>
                            <span class="item-price">DA${item.price.toFixed(2)} × ${item.quantity}</span>
                        </div>
                        <span class="item-total">DA${item.total.toFixed(2)}</span>
                    </div>
                `;
            });
            container.innerHTML = html;
        } else {
            summaryElement.style.display = 'none';
            container.innerHTML = '';
        }
        

        document.getElementById('summary-total').textContent = 'DA' + total.toFixed(2);
    }
    </script>
</body>
</html>