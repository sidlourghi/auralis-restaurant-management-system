<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'waiter') {
    header("Location: /log in/unified_login.php");
    exit();
}

$tables = [];
$tablesResult = $conn->query("SELECT * FROM restaurant_table");
while ($row = $tablesResult->fetch_assoc()) {
    $tables[] = $row;
}

$reservations = [];
$reservationResult = $conn->query("SELECT r.*, r.tableNumber FROM reservation r 
                                   JOIN restaurant_table t ON r.tableNumber = t.Number
                                   WHERE t.status = 'Reserved'");
if ($reservationResult) {
    while ($row = $reservationResult->fetch_assoc()) {
        $reservations[$row['tableNumber']] = $row;
    }
}


if (isset($_GET['update_table']) && isset($_GET['status'])) {
    $table_id = intval($_GET['update_table']);
    $status = $_GET['status'];
    
    if (in_array($status, ['available', 'occupied'])) {
        $stmt = $conn->prepare("UPDATE restaurant_table SET status = ? WHERE Number = ?");
        $stmt->bind_param("si", $status, $table_id);
        $stmt->execute();
    
        header("Location: tables.php?success=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AURALIS - Tables</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="new-styles.css">
    <style>
        .table-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .table-capacity {
            display: inline-flex;
            align-items: center;
            background-color: rgba(255, 255, 255, 0.2);
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .table-capacity i {
            margin-right: 5px;
        }
        
        /* Table card hover effect */
        .table-card {
            transition: all 0.3s ease;
        }
        
        .table-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.15);
        }
        
        /* Reservation popup styles */
        .reservation-popup {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
            padding: 20px;
            z-index: 1000;
            min-width: 300px;
            max-width: 90%;
        }
        
        .popup-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        
        .popup-header h3 {
            margin: 0;
            color: #333;
        }
        
        .close-popup {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            color: #666;
        }
        
        .popup-content {
            color: #333;
        }
        
        .popup-content div {
            margin-bottom: 10px;
        }
        
        .popup-content strong {
            display: inline-block;
            width: 80px;
            font-weight: 600;
        }
        
        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }
        
        .reserved-status {
            cursor: pointer;
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .reserved-status::after {
            content: '\f05a';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            margin-left: 5px;
            font-size: 16px;
            color: rgba(255, 255, 255, 0.8);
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
                <a href="tables.php" class="menu-item active">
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
                <h2>Table Management</h2>
                <div class="user-info">
                    <span>Welcome, <?= htmlspecialchars($_SESSION['role']) ?>!</span>
                </div>
            </header>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Table status updated successfully!
                </div>
            <?php endif; ?>

            <div class="content-wrapper">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-border-all"></i> Restaurant Tables</h3>
                    </div>
                    <div class="card-body">
                        <div class="tables-grid">
                            <?php foreach ($tables as $table): ?>
                                <div class="table-card <?= strtolower($table['status']) ?>">
                                    <div class="table-info">
                                        <div class="table-number">Table <?= $table['Number'] ?></div>
                                        <div class="table-capacity">
                                            <i class="fas fa-users"></i> <?= $table['capacity'] ?>
                                        </div>
                                    </div>
                                    
                                    <?php if (strtolower($table['status']) === 'reserved' && isset($reservations[$table['Number']])): ?>
                                        <div class="table-status reserved-status" onclick="showReservationDetails(<?= $table['Number'] ?>)">Reserved</div>
                                    <?php else: ?>
                                        <div class="table-status"><?= ucfirst($table['status']) ?></div>
                                    <?php endif; ?>
                                    
                                    <div class="table-actions">
                                        <select class="status-select" data-table="<?= $table['Number'] ?>" onchange="updateTableStatus(this.value, <?= $table['Number'] ?>)">
                                            <option value="">Change Status</option>
                                            <option value="available" <?= strtolower($table['status']) == 'available' ? 'disabled' : '' ?>>Available</option>
                                            <option value="occupied" <?= strtolower($table['status']) == 'occupied' ? 'disabled' : '' ?>>Occupied</option>
                                            <!-- Removed the Reserved option -->
                                        </select>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="overlay" id="overlay"></div>
    
    <div class="reservation-popup" id="reservation-popup">
        <div class="popup-header">
            <h3>Reservation Details</h3>
            <button class="close-popup" onclick="closePopup()">×</button>
        </div>
        <div class="popup-content" id="reservation-content">
        </div>
    </div>

    <script>
    const reservationData = <?= json_encode($reservations) ?>;
    
    function updateTableStatus(status, tableId) {
        if (status) {
            window.location.href = `tables.php?update_table=${tableId}&status=${status}`;
        }
    }
    
    function showReservationDetails(tableId) {
        const reservation = reservationData[tableId];
        if (!reservation) return;
        
        let content = `
            <div><strong>Name:</strong> ${reservation.name}</div>
            <div><strong>Email:</strong> ${reservation.email}</div>
            <div><strong>Date:</strong> ${reservation.date}</div>
            <div><strong>Time:</strong> ${reservation.time}</div>
            <div><strong>Request:</strong> ${reservation.request || 'None'}</div>
        `;
        
        document.getElementById('reservation-content').innerHTML = content;
        

        document.getElementById('reservation-popup').style.display = 'block';
        document.getElementById('overlay').style.display = 'block';
        event.stopPropagation();
    }
    
    function closePopup() {
        document.getElementById('reservation-popup').style.display = 'none';
        document.getElementById('overlay').style.display = 'none';
    }
    
    document.getElementById('overlay').addEventListener('click', closePopup);
    </script>
</body>
</html>