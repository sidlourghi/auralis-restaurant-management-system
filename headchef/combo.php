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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_combo"])) {
    $comboName = $_POST["comboName"];
    $comboPrice = $_POST["comboPrice"];
    $selectedDishes = $_POST["selectedDishes"];
    
    $dishesDescription = implode(", ", $selectedDishes);
    
    $sql = "INSERT INTO dish (name, description, price, category, image_url) 
            VALUES (?, ?, ?, 'Combo', 'images/combo.jpg')";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssd", $comboName, $dishesDescription, $comboPrice);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Combo added successfully!";
    } else {
        $_SESSION['error_message'] = "Error adding combo: " . $stmt->error;
    }
    
    $stmt->close();
    
    header("Location: combo.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["edit_combo"])) {
    $comboId = $_POST["comboId"];
    $comboName = $_POST["comboName"];
    $comboPrice = $_POST["comboPrice"];
    $selectedDishes = $_POST["selectedDishes"];
    
    $dishesDescription = implode(", ", $selectedDishes);
    
    $sql = "UPDATE dish SET name = ?, description = ?, price = ? WHERE dishID = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdi", $comboName, $dishesDescription, $comboPrice, $comboId);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Combo updated successfully!";
    } else {
        $_SESSION['error_message'] = "Error updating combo: " . $stmt->error;
    }
    
    $stmt->close();
    
    header("Location: combo.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_combo"])) {
    $comboId = $_POST["comboId"];
    
    $sql = "DELETE FROM dish WHERE dishID = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $comboId);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Combo has been deleted!";
    } else {
        $_SESSION['error_message'] = "Error deleting combo: " . $stmt->error;
    }
    
    $stmt->close();
    
    header("Location: combo.php");
    exit();
}

$successMessage = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : null;
$errorMessage = isset($_SESSION['error_message']) ? $_SESSION['error_message'] : null;

unset($_SESSION['success_message']);
unset($_SESSION['error_message']);

$combos = array();
$sql = "SELECT dishID, name, description, price, image_url FROM dish WHERE category = 'Combo'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $combos[] = $row;
    }
}


$dishesByCategory = array();
$categories = array("Pizza", "Pasta", "Donut", "Burger", "Salad", "Sandwich", 
                   "French Fries", "Ice Cream", "Beverages", "Taco", "Chicken Wings", "Steak");

foreach ($categories as $category) {
    $sql = "SELECT name FROM dish WHERE category = '$category'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $dishesByCategory[$category] = array();
        while($row = $result->fetch_assoc()) {
            $dishesByCategory[$category][] = $row['name'];
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auralis - Combo</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .add-combo-container {
            margin: 20px 0;
            text-align: right;
        }
        
        .add-combo-btn {
            background-color: #f96c00;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }
        
        .add-combo-btn:hover {
            background-color: #f96c00;
        }
        
        .add-combo-modal, .edit-combo-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        
        .add-combo-content, .edit-combo-content {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            width: 600px;
            max-width: 90%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            max-height: 80vh;
            overflow-y: auto;
        }
        
        .add-combo-header, .edit-combo-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .add-combo-title, .edit-combo-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
        }
        
        .add-combo-close, .edit-combo-close {
            font-size: 24px;
            cursor: pointer;
            color: #777;
        }
        
        .add-combo-form, .edit-combo-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        .form-group label {
            font-weight: 500;
            color: #555;
        }
        
        .form-group input {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .dishes-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .category-section {
            border: 1px solid #eee;
            border-radius: 5px;
            padding: 10px;
        }
        
        .category-title {
            font-weight: 600;
            margin-bottom: 10px;
            color: #444;
        }
        
        .dishes-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .dish-item {
            padding: 8px 12px;
            background-color: #f5f5f5;
            border-radius: 20px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.2s;
        }
        
        .dish-item:hover {
            background-color: #e0e0e0;
        }
        
        .dish-item.selected {
            background-color: #f96c00;
            color: white;
        }
        
        .add-combo-submit, .edit-combo-submit {
            background-color: #f96c00;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            margin-top: 15px;
            transition: all 0.3s;
        }
        
        .add-combo-submit:hover, .edit-combo-submit:hover {
            background-color: #f96c00;
        }
        
        .add-combo-submit:disabled, .edit-combo-submit:disabled {
            background-color: #cccccc;
            cursor: not-allowed;
        }
        
        .message {
            padding: 10px 15px;
            margin: 10px 0;
            border-radius: 5px;
            font-weight: 500;
        }
        
        .success-message {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        

        .combos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .combo-card {
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative;
        }
        
        .combo-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }
        
        .combo-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .combo-details {
            padding: 15px;
            cursor: pointer;
        }
        
        .combo-name {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        
        .combo-description {
            color: #666;
            margin-bottom: 12px;
            font-size: 14px;
            line-height: 1.4;
        }
        
        .combo-price {
            font-weight: 600;
            color: #555;
            font-size: 16px;
        }
        
        .combo-actions {
            position: absolute;
            top: 10px;
            right: 10px;
            display: flex;
            gap: 10px;
        }
        
        .action-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: white;
            opacity: 0.9;
            transition: all 0.2s;
        }
        
        .action-btn:hover {
            opacity: 1;
            transform: scale(1.1);
        }
        
        .delete-btn {
            background-color: #f96c00;
        }
        
        .delete-confirm-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1001;
            justify-content: center;
            align-items: center;
        }
        
        .delete-confirm-content {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            width: 400px;
            max-width: 90%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
        }
        
        .delete-confirm-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
        }
        
        .delete-confirm-message {
            color: #555;
            margin-bottom: 25px;
            line-height: 1.5;
        }
        
        .delete-confirm-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
        }
        
        .delete-confirm-btn {
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .delete-cancel {
            background-color: #f5f5f5;
            color: #333;
            border: 1px solid #ddd;
        }
        
        .delete-cancel:hover {
            background-color: #e5e5e5;
        }
        
        .delete-confirm {
            background-color: #f96c00;
            color: white;
            border: none;
        }
        
        .delete-confirm:hover {
            background-color: #f96c00;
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
                    <li class="active"><i class="fas fa-box"></i> Combo</li>
                    <li class="stock-item" onclick="window.location.href='stock.php'">
                        <span class="orders-text">
                            <i class="fas fa-th-large"></i> Stock
                        </span>
                    </li>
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
                    <h2>Combo</h2>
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
                <?php if(isset($successMessage)): ?>
                    <div class="message success-message">
                        <?php echo $successMessage; ?>
                    </div>
                <?php endif; ?>
                
                <?php if(isset($errorMessage)): ?>
                    <div class="message error-message">
                        <?php echo $errorMessage; ?>
                    </div>
                <?php endif; ?>
                
                <div class="add-combo-container">
                   <button class="sort-button" id="addComboBtn">
                      <i class="fas fa-plus"></i> Add New Combo
                   </button>
                   <button class="sort-button" onclick="window.location.href='combo.php';"> 
                      Refresh
                   </button>
                </div>
                
                <div class="combos-grid">
                    <?php if (!empty($combos)): ?>
                        <?php foreach ($combos as $combo): ?>
                            <div class="combo-card" data-id="<?php echo htmlspecialchars($combo['dishID']); ?>">
                                <div class="combo-actions">
                                    <div class="action-btn delete-btn" data-id="<?php echo htmlspecialchars($combo['dishID']); ?>" data-name="<?php echo htmlspecialchars($combo['name']); ?>">
                                        <i class="fas fa-trash"></i>
                                    </div>
                                </div>
                                <img src="../<?php echo htmlspecialchars($combo['image_url']); ?>" alt="<?php echo htmlspecialchars($combo['name']); ?>" class="combo-image">
                                <div class="combo-details" data-id="<?php echo htmlspecialchars($combo['dishID']); ?>" data-name="<?php echo htmlspecialchars($combo['name']); ?>" data-price="<?php echo htmlspecialchars($combo['price']); ?>" data-description="<?php echo htmlspecialchars($combo['description']); ?>">
                                    <h3 class="combo-name"><?php echo htmlspecialchars($combo['name']); ?></h3>
                                    <p class="combo-description"><?php echo htmlspecialchars($combo['description']); ?></p>
                                    <p class="combo-price"><?php echo number_format($combo['price'], 2); ?> DA</p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                            <p style="color: #666; font-size: 18px;">No combos available yet. Create your first combo!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="add-combo-modal" id="addComboModal">
        <div class="add-combo-content">
            <div class="add-combo-header">
                <h3 class="add-combo-title">Create New Combo</h3>
                <span class="add-combo-close" id="addComboClose">&times;</span>
            </div>
            
            <form class="add-combo-form" id="addComboForm" method="POST" action="combo.php">
                <div class="form-group">
                    <label for="comboName">Combo Name</label>
                    <input type="text" id="comboName" name="comboName" placeholder="Enter combo name" required>
                </div>
                
                <div class="form-group">
                    <label for="comboPrice">Price</label>
                    <input type="number" id="comboPrice" name="comboPrice" placeholder="Enter price" min="0" step="0.01" required>
                </div>
                
                <div class="form-group">
                    <label>Select Dishes</label>
                    <div class="dishes-container" id="dishesContainer">
                        <?php foreach ($dishesByCategory as $category => $dishes): ?>
                            <?php if (!empty($dishes)): ?>
                                <div class="category-section">
                                    <div class="category-title"><?php echo htmlspecialchars($category); ?></div>
                                    <div class="dishes-list">
                                        <?php foreach ($dishes as $dish): ?>
                                            <div class="dish-item" data-name="<?php echo htmlspecialchars($dish); ?>">
                                                <?php echo htmlspecialchars($dish); ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                
                <div id="selectedDishesContainer"></div>
                
                <input type="hidden" name="add_combo" value="1">
                <button type="submit" class="add-combo-submit" id="addComboSubmit" disabled>Add Combo</button>
            </form>
        </div>
    </div>
    
  
    <div class="edit-combo-modal" id="editComboModal">
        <div class="edit-combo-content">
            <div class="edit-combo-header">
                <h3 class="edit-combo-title">Edit Combo</h3>
                <span class="edit-combo-close" id="editComboClose">&times;</span>
            </div>
            
            <form class="edit-combo-form" id="editComboForm" method="POST" action="combo.php">
                <input type="hidden" id="editComboId" name="comboId">
                
                <div class="form-group">
                    <label for="editComboName">Combo Name</label>
                    <input type="text" id="editComboName" name="comboName" placeholder="Enter combo name" required>
                </div>
                
                <div class="form-group">
                    <label for="editComboPrice">Price</label>
                    <input type="number" id="editComboPrice" name="comboPrice" placeholder="Enter price" min="0" step="0.01" required>
                </div>
                
                <div class="form-group">
                    <label>Select Dishes</label>
                    <div class="dishes-container" id="editDishesContainer">
                        <?php foreach ($dishesByCategory as $category => $dishes): ?>
                            <?php if (!empty($dishes)): ?>
                                <div class="category-section">
                                    <div class="category-title"><?php echo htmlspecialchars($category); ?></div>
                                    <div class="dishes-list">
                                        <?php foreach ($dishes as $dish): ?>
                                            <div class="dish-item" data-name="<?php echo htmlspecialchars($dish); ?>">
                                                <?php echo htmlspecialchars($dish); ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                
         
                <div id="editSelectedDishesContainer"></div>
                
                <input type="hidden" name="edit_combo" value="1">
                <button type="submit" class="edit-combo-submit" id="editComboSubmit" disabled>Save Changes</button>
            </form>
        </div>
    </div>
    

    <div class="delete-confirm-modal" id="deleteConfirmModal">
        <div class="delete-confirm-content">
            <div class="delete-confirm-title">Delete Combo</div>
            <div class="delete-confirm-message">
                Are you sure you want to delete "<span id="deleteComboName"></span>"? This action cannot be undone.
            </div>
            <div class="delete-confirm-buttons">
                <button class="delete-confirm-btn delete-cancel" id="deleteCancelBtn">Cancel</button>
                <form id="deleteComboForm" method="POST" action="combo.php" style="display: inline;">
                    <input type="hidden" id="deleteComboId" name="comboId">
                    <input type="hidden" name="delete_combo" value="1">
                    <button type="submit" class="delete-confirm-btn delete-confirm">Delete</button>
                </form>
            </div>
        </div>
    </div>

    <script>
document.addEventListener('DOMContentLoaded', function() {

    const addComboBtn = document.getElementById('addComboBtn');
    const addComboModal = document.getElementById('addComboModal');
    const addComboClose = document.getElementById('addComboClose');
    const addComboForm = document.getElementById('addComboForm');
    const addComboSubmit = document.getElementById('addComboSubmit');
    const comboNameInput = document.getElementById('comboName');
    const comboPriceInput = document.getElementById('comboPrice');
    const dishItems = document.querySelectorAll('.dish-item');
    const selectedDishesContainer = document.getElementById('selectedDishesContainer');

   
    addComboBtn.addEventListener('click', function() {
        addComboModal.style.display = 'flex';
    });

    
    addComboClose.addEventListener('click', function() {
        addComboModal.style.display = 'none';
        addComboForm.reset();
        dishItems.forEach(item => item.classList.remove('selected')); 
        addComboSubmit.disabled = true;
        selectedDishesContainer.innerHTML = '';
    });

    const addDishItems = document.querySelectorAll('#dishesContainer .dish-item');
    
    addDishItems.forEach(item => {
        item.addEventListener('click', function() {
            this.classList.toggle('selected');
            checkAddFormValidity();
        });
    });

    
    function checkAddFormValidity() {
        const isNameValid = comboNameInput.value.trim() !== '';
        const isPriceValid = comboPriceInput.value.trim() !== '' && parseFloat(comboPriceInput.value) > 0;
        const selectedDishes = document.querySelectorAll('#dishesContainer .dish-item.selected');
        const isDishSelected = selectedDishes.length > 0;
        
        selectedDishesContainer.innerHTML = '';
        selectedDishes.forEach(dish => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'selectedDishes[]';
            input.value = dish.getAttribute('data-name');
            selectedDishesContainer.appendChild(input);
        });
        
        addComboSubmit.disabled = !(isNameValid && isPriceValid && isDishSelected);
    }

    comboNameInput.addEventListener('input', checkAddFormValidity);
    comboPriceInput.addEventListener('input', checkAddFormValidity);

    const editComboModal = document.getElementById('editComboModal');
    const editComboClose = document.getElementById('editComboClose');
    const editComboForm = document.getElementById('editComboForm');
    const editComboSubmit = document.getElementById('editComboSubmit');
    const editComboIdInput = document.getElementById('editComboId');
    const editComboNameInput = document.getElementById('editComboName');
    const editComboPriceInput = document.getElementById('editComboPrice');
    const editDishItems = document.querySelectorAll('#editDishesContainer .dish-item');
    const editSelectedDishesContainer = document.getElementById('editSelectedDishesContainer');
    const comboDetails = document.querySelectorAll('.combo-details');

    comboDetails.forEach(combo => {
        combo.addEventListener('click', function() {
            const comboId = this.getAttribute('data-id');
            const comboName = this.getAttribute('data-name');
            const comboPrice = this.getAttribute('data-price');
            const comboDescription = this.getAttribute('data-description');
            
            editComboIdInput.value = comboId;
            editComboNameInput.value = comboName;
            editComboPriceInput.value = comboPrice;
            
            const dishesArray = comboDescription.split(', ');
            editDishItems.forEach(item => {
                const dishName = item.getAttribute('data-name');
                item.classList.toggle('selected', dishesArray.includes(dishName));
            });
            
            checkEditFormValidity();
            editComboModal.style.display = 'flex';
        });
    });

    editComboClose.addEventListener('click', function() {
        editComboModal.style.display = 'none';
        editComboForm.reset();
        editDishItems.forEach(item => item.classList.remove('selected'));
        editComboSubmit.disabled = true;
        editSelectedDishesContainer.innerHTML = '';
    });

    editDishItems.forEach(item => {
        item.addEventListener('click', function() {
            this.classList.toggle('selected');
            checkEditFormValidity();
        });
    });

    function checkEditFormValidity() {
        const isNameValid = editComboNameInput.value.trim() !== '';
        const isPriceValid = editComboPriceInput.value.trim() !== '' && parseFloat(editComboPriceInput.value) > 0;
        const selectedDishes = document.querySelectorAll('#editDishesContainer .dish-item.selected');
        const isDishSelected = selectedDishes.length > 0;
        
        editSelectedDishesContainer.innerHTML = '';
        selectedDishes.forEach(dish => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'selectedDishes[]';
            input.value = dish.getAttribute('data-name');
            editSelectedDishesContainer.appendChild(input);
        });
        
        editComboSubmit.disabled = !(isNameValid && isPriceValid && isDishSelected);
    }

    editComboNameInput.addEventListener('input', checkEditFormValidity);
    editComboPriceInput.addEventListener('input', checkEditFormValidity);

   
    const deleteButtons = document.querySelectorAll('.delete-btn');
    const deleteConfirmModal = document.getElementById('deleteConfirmModal');
    const deleteCancelBtn = document.getElementById('deleteCancelBtn');
    const deleteComboIdInput = document.getElementById('deleteComboId');
    const deleteComboNameSpan = document.getElementById('deleteComboName');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation();
            const comboId = this.getAttribute('data-id');
            const comboName = this.getAttribute('data-name');
            
            deleteComboIdInput.value = comboId;
            deleteComboNameSpan.textContent = comboName;
            deleteConfirmModal.style.display = 'flex';
        });
    });

    deleteCancelBtn.addEventListener('click', function() {
        deleteConfirmModal.style.display = 'none';
    });

 
    window.addEventListener('click', function(e) {
        if (e.target === addComboModal) {
            addComboModal.style.display = 'none';
            addComboForm.reset();
            dishItems.forEach(item => item.classList.remove('selected'));
            addComboSubmit.disabled = true;
            selectedDishesContainer.innerHTML = '';
        }
        if (e.target === editComboModal) {
            editComboModal.style.display = 'none';
            editComboForm.reset();
            editDishItems.forEach(item => item.classList.remove('selected'));
            editComboSubmit.disabled = true;
            editSelectedDishesContainer.innerHTML = '';
        }
        if (e.target === deleteConfirmModal) {
            deleteConfirmModal.style.display = 'none';
        }
    });

    const editNameButton = document.getElementById('editNameButton');
    const editNameModal = document.getElementById('editNameModal');
    const editNameClose = document.querySelector('.profile-edit-close');
    const saveNameButton = document.getElementById('saveNameButton');
    const newFirstName = document.getElementById('newFirstName');
    const newLastName = document.getElementById('newLastName');
    const userAvatar = document.getElementById('userAvatar');
    const userName = document.getElementById('userName');

    editNameButton.addEventListener('click', function() {
        editNameModal.style.display = 'flex';
    });

    editNameClose.addEventListener('click', function() {
        editNameModal.style.display = 'none';
    });

    saveNameButton.addEventListener('click', function() {
        const firstName = newFirstName.value.trim();
        const lastName = newLastName.value.trim();
        
        if (firstName && lastName) {
            userName.textContent = firstName + ' ' + lastName;
            userAvatar.textContent = firstName.charAt(0) + lastName.charAt(0);
            editNameModal.style.display = 'none';
        } else {
            alert('Please enter your first and last name');
        }
    });

}); 
</script>
<script src="scripts.js"></script>
</body>
</html>