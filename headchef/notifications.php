<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'chef') {
    header("Location: /log in/unified_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auralis - Notifications</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .orders-container {
        margin-top: 20px;
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }
    
    .order-card {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
        background-color: #fafafa;
    }
    
    .order-card:hover {
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        background-color: #f5f5f5;
    }
    
    .order-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eeeeee;
    }
    
    .order-id {
        font-weight: bold;
        color:rgb(0, 0, 0); 
    }
    
    .order-status {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        display: inline-flex;
        align-items: center;
    }
    
    .order-status i {
        margin-right: 5px;
        font-size: 14px;
    }
    
    .status-pending {
        background-color: #eceff1;
        color: #546e7a;
        border: 1px solid #cfd8dc;
    }
    .status-accepted {
        background-color: #e8eaf6;
        color: #3949ab;
        border: 1px solid #c5cae9;
    }
    .status-prepared {
        background-color: #e3f2fd;
        color: #1976d2;
        border: 1px solid #bbdefb;
    }
    .status-ready-for-pickup {
        background-color: #e8f5e9;
        color: #2e7d32;
        border: 1px solid #c8e6c9;
    }
    .status-delivered {
        background-color: #e0f7fa;
        color: #00838f;
        border: 1px solid #b2ebf2;
    }
    .status-rejected {
        background-color: #ffebee;
        color: #c62828;
        border: 1px solid #ffcdd2;
    }
    
    .order-details {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 15px;
    }
    
    .detail-item {
        margin-bottom: 8px;
    }
    
    .detail-label {
      font-weight: bold;
      color:rgb(0, 0, 0); 
      font-size: 13px;
    }
    
    .detail-value {
        color: #424242;
        font-size: 14px;
    }
    
    .no-orders {
        text-align: center;
        padding: 40px;
        color: #9e9e9e;
        font-size: 18px;
        background-color: #fafafa;
        border-radius: 8px;
    }

    .sidebar-menu li {
         position: relative;
    }
    
    .menu-item {
    position: relative; 
    cursor: pointer; 
}

    .menu-item::after {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      z-index: 1;
    }

    .menu-text {
      position: relative;
      z-index: 2; 
      pointer-events: none; 
    }

    .menu-item:hover {
       background-color: rgba(52, 152, 219, 0.1);
    }
    
    
    .order-status i.fa-clock { color: #78909c; }
    .order-status i.fa-check { color: #5c6bc0; }
    .order-status i.fa-utensils { color: #1e88e5; }
    .order-status i.fa-box-open { color: #43a047; }
    .order-status i.fa-check-circle { color: #00acc1; }
    .order-status i.fa-times-circle { color: #ef5350; }

    .status-select {
        display: none;
        position: absolute;
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        z-index: 100;
        padding: 5px 0;
        min-width: 180px;
    }

    .status-select.show {
        display: block;
    }

    .status-option {
        padding: 8px 15px;
        cursor: pointer;
        display: flex;
        align-items: center;
    }

    .status-option:hover {
        background-color: #f5f5f5;
    }

    .status-option i {
        margin-right: 8px;
        font-size: 14px;
    }

    .order-status-wrapper {
        position: relative;
        display: inline-block;
    }

    .order-status {
        cursor: pointer;
        user-select: none;
    }

    .add-combo-container {
            display: flex;
            justify-content: flex-end; 
            gap: 15px; 
    }
    
</style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <div class="logo-container">
                <div class="logo"><i class="fas fa-utensils"></i> AURALIS</div>
                <div class="sidebar-toggle"><i class="fas fa-bars"></i></div>
            </div>
            
            <div class="restaurant-info">
                <div class="restaurant-image">
                    <img src="pic/rs.jpg" alt="Restaurant Logo">
                </div>
                <div class="restaurant-details">
                    <h3><i> - AURALIS -</i></h3>
                    <p>Rue Amira Mokhtar -Jijel-</p>
                </div>
            </div>
            
            <div class="sidebar-section">
                <h4>MANAGE</h4>
                <ul class="sidebar-menu">
                    <li onclick="window.location.href='menu.php'">
                        <span class="orders-text">
                            <i class="fas fa-utensils"></i> Menu
                        </span>
                    </li>
                    <li class="combo-item" onclick="window.location.href='combo.php'">
                        <span class="orders-text">
                            <i class="fas fa-box"></i> Combo
                        </span>
                    </li>
                    <li class="stock-item" onclick="window.location.href='stock.php'">
                        <span class="orders-text">
                            <i class="fas fa-th-large"></i> Stock
                        </span>
                    </li>
                    <li class="active"><i class="fas fa-tasks"></i> Orders</li>
                </ul>
            </div>
            
            <div class="sidebar-section">
                <h4>APPLICATIONS</h4>
                <ul class="sidebar-menu">
                    <li id="logoutButton" class="logout-button"><i class="fas fa-sign-out-alt"></i> Log out</li>
                </ul>
            </div>
        </div>
        
        <div class="main-content">
            <div class="header">
                <div class="page-title">
                    <h2>Orders</h2>
                </div>
                <div class="header-actions">
                    <a href="notifications.php" class="notifications active"><i class="fas fa-bell"></i></a>
                    <div class="user-profile">
                      <div class="avatar" id="userAvatar">GH</div>
                      <div class="user-info">
                          <h4 id="userName">Gheribi Hakim</h4>
                          <button id="editNameButton" class="edit-profile-btn">
                             <i class="fas fa-pencil-alt"></i> Edit
                          </button>
                      </div>
                   </div>

                   <div id="editNameModal" class="profile-edit-modal">
                        <div class="profile-edit-content">
                            <span class="profile-edit-close">&times;</span>
                            <h3>Edit Your Name</h3>
                            <div class="profile-edit-field">
                                <input type="text" id="newFirstName" placeholder="First Name" value="Gheribi">
                            </div>
                            <div class="profile-edit-field">
                                <input type="text" id="newLastName" placeholder="Last Name" value="Hakim">
                            </div>
                            <button id="saveNameButton" class="profile-edit-btn">Save</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="content">
                <div class="search-bar">
                   <div class="search-input">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Search by customer name or order ID...">
                    </div>
                   <button class="sort-button" onclick="window.location.reload();"> 
                      Refresh
                   </button>
                </div>
                <div class="orders-container">
                <?php
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $dbname = "resturant";

                 try {
                       $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
                       $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
                       $stmt = $conn->prepare("SELECT id, userID, name, phone, price, paymethode, adress, state, timestamp FROM orders ORDER BY timestamp DESC");
                       $stmt->execute();
    
                       $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
                       if (count($orders) > 0) {
                         foreach ($orders as $order) {
                         echo '<div class="order-card" data-order-id="' . htmlspecialchars($order['id']) . '" data-customer-name="' . htmlspecialchars(strtolower($order['name'])) . '">';
                         echo '<div class="order-header">';
                         echo '<span class="order-id">Order #' . htmlspecialchars($order['id']) . '</span>';
             
                          $statusConfig = [
                              'pending' => ['icon' => 'fa-clock', 'class' => 'status-pending', 'text' => 'pending'],
                              'preparing' => ['icon' => 'fa-utensils', 'class' => 'status-prepared', 'text' => 'preparing'],
                              'ready' => ['icon' => 'fa-box-open', 'class' => 'status-ready-for-pickup', 'text' => 'ready'],
                              'delivered' => ['icon' => 'fa-check-circle', 'class' => 'status-delivered', 'text' => 'delivered'],
                              'cancelled' => ['icon' => 'fa-times-circle', 'class' => 'status-rejected', 'text' => 'cancelled']
                            ];
            
                         $status = strtolower(trim($order['state']));
                         $config = $statusConfig[$status] ?? $statusConfig['pending'];
            
                         echo '<div class="order-status-wrapper">';
                         echo '<span class="order-status ' . $config['class'] . '" data-order-id="' . $order['id'] . '" data-current-status="' . $status . '">';
                         echo '<i class="fas ' . $config['icon'] . '"></i> ';
                         echo htmlspecialchars($config['text']);
                         echo '</span>';
            
                         echo '<div class="status-select" id="status-select-' . $order['id'] . '">';
                         foreach ($statusConfig as $key => $option) {
                             echo '<div class="status-option" data-status="' . $key . '">';
                             echo '<i class="fas ' . $option['icon'] . '"></i> ';
                             echo htmlspecialchars($option['text']);
                             echo '</div>';
                            }
                         echo '</div>';
                         echo '</div>';
                         echo '</div>'; 
            
                         echo '<div class="order-details">';
            
                         echo '<div class="detail-item">';
                         echo '<div class="detail-label">Customer Name</div>';
                         echo '<div class="detail-value">' . htmlspecialchars($order['name']) . '</div>';
                         echo '</div>';
            
                         echo '<div class="detail-item">';
                         echo '<div class="detail-label">Phone</div>';
                         echo '<div class="detail-value">' . htmlspecialchars($order['phone']) . '</div>';
                         echo '</div>';
            
                         echo '<div class="detail-item">';
                         echo '<div class="detail-label">Total Price</div>';
                         echo '<div class="detail-value">' . htmlspecialchars($order['price']) . ' DZD</div>';
                         echo '</div>';
            
                         echo '<div class="detail-item">';
                         echo '<div class="detail-label">Payment Method</div>';
                         echo '<div class="detail-value">' . htmlspecialchars($order['paymethode']) . '</div>';
                         echo '</div>';
            
                         echo '<div class="detail-item">';
                         echo '<div class="detail-label">Address</div>';
                         echo '<div class="detail-value">' . htmlspecialchars($order['adress']) . '</div>';
                         echo '</div>';
            
                         echo '<div class="detail-item">';
                         echo '<div class="detail-label">Order Time</div>';
                         echo '<div class="detail-value">' . htmlspecialchars($order['timestamp']) . '</div>';
                         echo '</div>';
            
                         echo '</div>'; 
                         echo '</div>'; 
                        }
                        } else {
                             echo '<div class="no-orders">';
                             echo '<i class="fas fa-bell-slash" style="font-size: 40px; margin-bottom: 15px;"></i>';
                             echo '<p>No orders found</p>';
                             echo '</div>';
                            }
                    } catch(PDOException $e) {
                       echo '<div class="no-orders">';
                       echo '<i class="fas fa-exclamation-triangle" style="font-size: 40px; margin-bottom: 15px;"></i>';
                       echo '<p>Error connecting to database: ' . $e->getMessage() . '</p>';
                       echo '</div>';
                    }
                ?>
                </div>
            </div>
        </div>
    </div>
    
    <script>
      document.querySelectorAll('.menu-item').forEach(item => {
         item.addEventListener('click', function() {
         window.location.href = 'index.html';
         });
        });
    </script>
    <script>
      document.querySelectorAll('.order-status').forEach(statusElement => {
          statusElement.addEventListener('click', function(e) {
              e.stopPropagation();
              const orderId = this.getAttribute('data-order-id');
              const selectElement = document.getElementById(`status-select-${orderId}`);
        
              document.querySelectorAll('.status-select').forEach(el => {
                 if (el !== selectElement) el.classList.remove('show');
                });
        
              selectElement.classList.toggle('show');
            });
       });

       document.querySelectorAll('.status-option').forEach(option => {
         option.addEventListener('click', function() {
          const newStatus = this.getAttribute('data-status');
          const selectElement = this.closest('.status-select');
          const orderId = selectElement.id.replace('status-select-', '');
          const statusElement = document.querySelector(`.order-status[data-order-id="${orderId}"]`);
        
          const statusConfig = {
              'pending': {icon: 'fa-clock', class: 'status-pending', text: 'pending'},
              'preparing': {icon: 'fa-utensils', class: 'status-prepared', text: 'preparing'},
              'ready': {icon: 'fa-box-open', class: 'status-ready-for-pickup', text: 'ready'},
              'delivered': {icon: 'fa-check-circle', class: 'status-delivered', text: 'delivered'},
              'cancelled': {icon: 'fa-times-circle', class: 'status-rejected', text: 'cancelled'}
            };
        
          const config = statusConfig[newStatus] || statusConfig['pending'];
        
          statusElement.className = `order-status ${config.class}`;
          statusElement.innerHTML = `<i class="fas ${config.icon}"></i> ${config.text}`;
          statusElement.setAttribute('data-current-status', newStatus);
        
          selectElement.classList.remove('show');
        
          updateOrderStatus(orderId, newStatus);
          });
        });

        document.addEventListener('click', function() {
           document.querySelectorAll('.status-select').forEach(el => {
             el.classList.remove('show');
            });
        });

       function updateOrderStatus(orderId, newStatus) {
          fetch('update_status.php', {
             method: 'POST',
             headers: {
                 'Content-Type': 'application/x-www-form-urlencoded',
               },
             body: `order_id=${orderId}&new_status=${encodeURIComponent(newStatus)}`
           })
          .then(response => response.json())
          .then(data => {
              if (!data.success) {
                 alert('Error updating status: ' + (data.message || 'Unknown error'));
                }
            })
          .catch(error => {
             console.error('Error:', error);
             alert('Error updating status');
           });
        }

        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            const orderCards = document.querySelectorAll('.order-card');
            
            if (searchTerm === '') {
                orderCards.forEach(card => {
                    card.style.display = 'block';
                });
                return;
            }
            
            orderCards.forEach(card => {
                const orderId = card.getAttribute('data-order-id');
                const customerName = card.getAttribute('data-customer-name');
                
                const isOrderIdMatch = 
                    orderId.includes(searchTerm) || 
                    ("order #" + orderId).includes(searchTerm) ||
                    ("#" + orderId).includes(searchTerm);
                    
                const isCustomerMatch = customerName.includes(searchTerm);
                
                if (isOrderIdMatch || isCustomerMatch) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    </script>
    <script src="scripts.js"></script>
</body>
</html>