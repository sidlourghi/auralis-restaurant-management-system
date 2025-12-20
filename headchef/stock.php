<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'chef') {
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

$sql = "SELECT id, name, category, quantity, unit, last_updated FROM stock_items";
$result = $conn->query($sql);

$stockItems = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $stockItems[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auralis - Stock Management</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
       
        .stock-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-top: 20px;
            overflow-x: auto;
        }
        
        .stock-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            min-width: 800px;
        }
        
        .stock-table th, .stock-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .stock-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #555;
        }
        
        .stock-table tr:hover {
            background-color: #f5f5f5;
        }
        
        .stock-table tr.low-stock {
            background-color: #ffebee;
        }
        
        .stock-table tr.low-stock:hover {
            background-color: #ffcdd2;
        }
        
        .status-available {
            color: #28a745;
            font-weight: 500;
        }
        
        .status-low {
            color:rgb(219, 57, 13);
            font-weight: 500;
        }
        
        .status-out {
            color: #dc3545;
            font-weight: 500;
        }
        
        .quantity-edit {
            display: flex;
            align-items: center;
        }
        
        .quantity-edit input {
            width: 100px; 
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-align: center;
            -moz-appearance: textfield; 
        }
        
       
        .quantity-edit input::-webkit-outer-spin-button,
        .quantity-edit input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        
        .quantity-edit button {
            background: none;
            border: none;
            color: #f96c00;
            cursor: pointer;
            margin-left: 5px;
            font-size: 16px;
        }
        
        .quantity-edit button:hover {
            color: #f96c00;
        }
        
        .category-filter {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .category-filter button {
            padding: 8px 15px;
            border: 1px solid #ddd;
            background-color: white;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .category-filter button.active {
            background-color: #f96c00;
            color: white;
            border-color: #f96c00;
        }
        
        .category-filter button:hover {
            background-color: #f8f9fa;
        }
        
        .action-icon {
            color: #f96c00;
            cursor: pointer;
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
                    <li class="active"><i class="fas fa-th-large"></i> Stock</li>
                    <li class="orders-item" onclick="window.location.href='notifications.php'">
                        <span class="orders-text">
                            <i class="fas fa-tasks"></i> Orders
                        </span>
                    </li>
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
                    <h2>Stock Management</h2>
                </div>
                <div class="header-actions">
                    <a href="notifications.php" class="notifications"><i class="fas fa-bell"></i></a>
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
                        <input type="text" id="searchInput" placeholder="Search items...">
                    </div>
                    <div class="sort-dropdown">
                        <button class="sort-button" onclick="window.location.reload();"> Refrech</button>
                    </div>
                </div>
                
                <div class="category-filter">
                    <button class="active" data-category="all">All</button>
                    <?php
                    
                    $uniqueCategories = array_unique(array_column($stockItems, 'category'));
                    foreach ($uniqueCategories as $category) {
                        echo '<button data-category="' . htmlspecialchars($category) . '">' . htmlspecialchars($category) . '</button>';
                    }
                    ?>
                </div>
                
                <div class="stock-container">
                    <table class="stock-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Quantity</th>
                                <th>Unit</th>
                                <th>Status</th>
                                <th>Last Updated</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="stockTableBody">
                            <?php
                            foreach ($stockItems as $item) {
                                $status = '';
                                $statusClass = '';
                                
                             
                                if ($item['quantity'] == 0) {
                                    $status = 'Out of Stock';
                                    $statusClass = 'status-out';
                                } elseif ($item['quantity'] <= 10) {
                                    $status = 'Low';
                                    $statusClass = 'status-low';
                                } else {
                                    $status = 'Available';
                                    $statusClass = 'status-available';
                                }
                                
                                $rowClass = ($item['quantity'] <= 10) ? 'class="low-stock"' : '';
                                
                                echo '<tr ' . $rowClass . '>
                                    <td>' . htmlspecialchars($item['name']) . '</td>
                                    <td>' . htmlspecialchars($item['category']) . '</td>
                                    <td>
                                        <div class="quantity-edit">
                                            <input type="number" value="' . htmlspecialchars($item['quantity']) . '" min="0" data-id="' . $item['id'] . '">
                                            <button class="save-quantity" data-id="' . $item['id'] . '">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td>' . htmlspecialchars($item['unit']) . '</td>
                                    <td class="' . $statusClass . '">' . $status . '</td>
                                    <td>' . htmlspecialchars($item['last_updated']) . '</td>
                                    <td><i class="fas fa-check action-icon"></i></td>
                                </tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
           
            document.querySelectorAll('input[type="number"]').forEach(input => {
                input.addEventListener('keydown', function(e) {
              
                    if (e.key === 'ArrowUp' || e.key === 'ArrowDown') {
                        e.preventDefault();
                    }
                });
            });

         
            document.getElementById('searchInput').addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = document.querySelectorAll('#stockTableBody tr');
                
                rows.forEach(row => {
                    const name = row.cells[0].textContent.toLowerCase();
                    const category = row.cells[1].textContent.toLowerCase();
                    if (name.includes(searchTerm) || category.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });

    
            document.querySelectorAll('.category-filter button').forEach(button => {
                button.addEventListener('click', function() {
                    document.querySelectorAll('.category-filter button').forEach(btn => {
                        btn.classList.remove('active');
                    });
                    this.classList.add('active');
                    
                    const category = this.getAttribute('data-category');
                    const rows = document.querySelectorAll('#stockTableBody tr');
                    
                    rows.forEach(row => {
                        const rowCategory = row.cells[1].textContent;
                        if (category === 'all' || rowCategory === category) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            });

          
            document.querySelectorAll('.save-quantity').forEach(button => {
    button.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        const input = document.querySelector(`input[data-id="${id}"]`);
        const newQuantity = parseInt(input.value);
        const row = this.closest('tr');
        
       
        if (!isNaN(newQuantity)) {
           
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            this.disabled = true;
            
        
            fetch('update_quantity.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `id=${encodeURIComponent(id)}&quantity=${encodeURIComponent(newQuantity)}`
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                 
                    const date = new Date();
                    const formattedDate = date.toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'short',
                        day: 'numeric'
                    });
                    
                  
                    row.cells[5].textContent = formattedDate;
                    
                 
                    let status, statusClass;
                    if (newQuantity === 0) {
                        status = 'Out of Stock';
                        statusClass = 'status-out';
                        row.classList.add('low-stock');
                    } else if (newQuantity <= 10) {
                        status = 'Low';
                        statusClass = 'status-low';
                        row.classList.add('low-stock');
                    } else {
                        status = 'Available';
                        statusClass = 'status-available';
                        row.classList.remove('low-stock');
                    }
                    
                    row.cells[4].textContent = status;
                    row.cells[4].className = statusClass;
                    
                  
                    alert('Quantity updated successfully!');
                } else {
                    throw new Error(data.message || 'Unknown server error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error while updating:' + error.message);
              
                input.value = row.cells[2].querySelector('input').defaultValue;
            })
            .finally(() => {
              
                this.innerHTML = '<i class="fas fa-check"></i>';
                this.disabled = false;
            });
        } else {
            alert('Please enter a valid number');
            input.focus();
        }
    });
});
        });
    </script>
    <script src="scripts.js"></script>
</body>
</html>