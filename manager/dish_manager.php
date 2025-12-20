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
                u.role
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
    return $result->fetch_assoc();
}

function getRestaurantInfo($conn)
{

    return [
        'name' => 'AURALIS',
        'address' => 'rue amira mokhtar, Jijel'
    ];
}

function getCategories($conn)
{
    $sql = "SELECT DISTINCT category FROM dish ORDER BY category";
    $result = $conn->query($sql);
    $categories = [];

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row['category'];
        }
    }

    return $categories;
}

function sanitizeInput($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function validateImage($file)
{
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/jfif'];
    $maxSize = 5 * 1024 * 1024;

    if ($file['size'] > $maxSize) {
        return "Image size exceeds 5MB limit";
    }

    if (!in_array($file['type'], $allowedTypes)) {
        return "Only JPG, PNG, GIF, WEBP, and JFIF files are allowed";
    }

    return true;
}

function getImageFullPath($imageFileName)
{
    return "/images/" . $imageFileName;
}

$edit_mode = false;
$dish_to_edit = null;

if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $sql = "SELECT * FROM dish WHERE dishID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $dish_to_edit = $result->fetch_assoc();
        $edit_mode = true;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_dish']) || isset($_POST['update_dish'])) {
        $name = sanitizeInput($_POST['name']);
        $description = sanitizeInput($_POST['description']);
        $price = floatval($_POST['price']);
        $category = $_POST['category'];
        $error_message = null;

        if (empty($name) || strlen($name) > 100) {
            $error_message = "Dish name is required and must be less than 100 characters";
        } elseif ($price <= 0 || $price > 9999.99) {
            $error_message = "Price must be greater than 0 and less than 10,000";
        } elseif (empty($category) || strlen($category) > 50) {
            $error_message = "Category is required and must be less than 50 characters";
        } elseif (strlen($description) > 500) {
            $error_message = "Description must be less than 500 characters";
        }

        $image_url = "";
        if (isset($_POST['update_dish']) && isset($_POST['current_image'])) {
            $image_url = $_POST['current_image'];
        }

        if (isset($_FILES["image"]) && $_FILES["image"]["error"] != 4) {
            $validation = validateImage($_FILES["image"]);

            if ($validation === true) {
                $target_dir = $_SERVER['DOCUMENT_ROOT'] . "/images/";

                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }

                $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
                $new_filename = uniqid('dish_') . '.' . $file_extension;
                $target_file = $target_dir . $new_filename;

                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    if (isset($_POST['update_dish']) && !empty($_POST['current_image'])) {
                        $old_image_path = $_SERVER['DOCUMENT_ROOT'] . "/" . $_POST['current_image'];
                        if (file_exists($old_image_path)) {
                            unlink($old_image_path);
                        }
                    }

                    $image_url = "/images/" . $new_filename;
                } else {
                    $error_message = "Failed to upload image";
                }
            } else {
                $error_message = $validation;
            }
        }

        if (!$error_message) {
            if (isset($_POST['update_dish'])) {
                $dishID = $_POST['dishID'];
                $sql = "UPDATE dish SET name = ?, description = ?, price = ?, category = ?, image_url = ? WHERE dishID = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssdssi", $name, $description, $price, $category, $image_url, $dishID);
            } else {
                $sql = "INSERT INTO dish (name, description, price, category, image_url) VALUES (?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssdss", $name, $description, $price, $category, $image_url);
            }

            if ($stmt->execute()) {
                $success_message = isset($_POST['update_dish']) ? "Dish updated successfully" : "Dish added successfully";
                header("Location: dish_manager.php?success=" . urlencode($success_message));
                exit();
            } else {
                $error_message = "Error: " . $conn->error;
            }
        }
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $sql = "SELECT image_url FROM dish WHERE dishID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $image_url = $row['image_url'];
        $image_path = $_SERVER['DOCUMENT_ROOT'] . "/images/" . $image_url;
    }

    $sql = "DELETE FROM dish WHERE dishID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        if (!empty($image_path) && file_exists($image_path)) {
            unlink($image_path);
        }

        $success_message = "Dish deleted successfully";
    } else {
        $error_message = "Error: " . $conn->error;
    }
}

if (isset($_GET['success'])) {
    $success_message = $_GET['success'];
}

$categories = getCategories($conn);

$sql = "SELECT * FROM dish ORDER BY category, name";
$dishes_result = $conn->query($sql);

$dishes_by_category = [];
if ($dishes_result && $dishes_result->num_rows > 0) {
    while ($row = $dishes_result->fetch_assoc()) {
        $dishes_by_category[$row['category']][] = $row;
    }
}

$managerInfo = getManagerInfo($conn, $_SESSION['user_id']);
$restaurantInfo = getRestaurantInfo($conn);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dish Management - <?php echo htmlspecialchars($restaurantInfo['name']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="dish_manager.css">
</head>

<body>
    <div class="container">
        <!-- Update the sidebar HTML structure -->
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
        <a href="manager.php" class="nav-item">
            <i class="fas fa-th-large"></i> Analytics
        </a>
        <a href="dish_manager.php" class="nav-item active">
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
                    <div style="display: flex; align-items: center;">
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
                            <button id="refreshPage" class="btn" style="margin-right: 10px; background-color: transparent; border: 1px solid #ddd; padding: 8px 16px; border-radius: 4px;">
                                <i class="fas fa-sync-alt"></i> Refresh Page
                            </button>
                        </div>
                    </div>
                    <h1 class="restaurant-title" style="padding-left: 0;">Dish Management</h1>
                </div>
            </div>

            <div class="content-wrapper">
                <?php if (isset($success_message)): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_message); ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>

                <div style="margin-bottom: 20px;">
                    <button id="showAddDishModal" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New Dish
                    </button>
                </div>

                <div class="dishes-list-container">
                    <h2>Dish List</h2>

                    <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                        <input type="text" id="searchDish" placeholder="Search dishes..." style="flex: 1; padding: 10px; border: 1px solid var(--border-color); border-radius: 8px;">
                        <select id="categoryFilter" style="padding: 10px; border: 1px solid var(--border-color); border-radius: 8px; min-width: 150px;">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo htmlspecialchars($category); ?>"><?php echo htmlspecialchars($category); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <?php if (!empty($dishes_by_category)): ?>
                        <div id="dishesContainer">
                            <?php foreach ($dishes_by_category as $category => $dishes): ?>
                                <div class="category-section" data-category="<?php echo htmlspecialchars($category); ?>">
                                    <div class="category-header"><?php echo htmlspecialchars($category); ?></div>
                                    <div class="dishes-grid">
                                        <?php foreach ($dishes as $dish): ?>
                                            <div class="dish-card" data-name="<?php echo htmlspecialchars(strtolower($dish['name'])); ?>" data-category="<?php echo htmlspecialchars($dish['category']); ?>">
                                                <div class="dish-image">
                                                    <?php
                                                    $image_full_path = $dish['image_url'];
                                                    if (!empty($dish['image_url']) && file_exists($_SERVER['DOCUMENT_ROOT'] . $image_full_path)):
                                                    ?>
                                                        <img src="<?php echo htmlspecialchars($image_full_path); ?>" alt="<?php echo htmlspecialchars($dish['name']); ?>">
                                                    <?php else: ?>
                                                        <div class="no-image">
                                                            <i class="fas fa-image"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="dish-info">
                                                    <div class="dish-name"><?php echo htmlspecialchars($dish['name']); ?></div>
                                                    <div class="dish-description"><?php echo htmlspecialchars($dish['description']); ?></div>
                                                    <div class="dish-price"><?php echo number_format($dish['price'], 2); ?> DA</div>
                                                </div>
                                                <div class="dish-actions">
                                                    <?php
                                                    $dish_data = $dish;
                                                    $dish_data['image_url'] = $image_full_path;
                                                    ?>
                                                    <button class="btn" onclick="editDish(<?php echo htmlspecialchars(json_encode($dish_data)); ?>)" style="background-color: #ffc107; color: white; border: none; padding: 8px; border-radius: 4px; cursor: pointer;">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn" onclick="confirmDelete(<?php echo $dish['dishID']; ?>, '<?php echo htmlspecialchars(addslashes($dish['name'])); ?>')" style="background-color: var(--danger-color); color: white; border: none; padding: 8px; border-radius: 4px; cursor: pointer; margin-left: 8px;">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div id="dishModal" style="display: none; position: fixed; z-index: 1000; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); overflow: auto;">
        <div style="position: relative; background-color: white; margin: 10% auto; padding: 20px; width: 70%; max-width: 800px; border-radius: 8px; box-shadow: 0 4px 16px rgba(0,0,0,0.2);">
            <span onclick="closeModal()" style="position: absolute; top: 10px; right: 20px; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>

            <h2 id="modalTitle">Add New Dish</h2>

            <form id="dishForm" method="POST" enctype="multipart/form-data">
                <input type="hidden" id="dishID" name="dishID">
                <input type="hidden" id="currentImage" name="current_image">

                <div style="margin-bottom: 20px;">
                    <label for="name" style="display: block; margin-bottom: 8px; font-weight: bold;">Dish Name</label>
                    <input type="text" id="name" name="name" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="description" style="display: block; margin-bottom: 8px; font-weight: bold;">Description</label>
                    <textarea id="description" name="description" rows="3" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;"></textarea>
                </div>

                <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                    <div style="flex: 1;">
                        <label for="price" style="display: block; margin-bottom: 8px; font-weight: bold;">Price</label>
                        <input type="number" id="price" name="price" step="0.01" min="0" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                    </div>

                    <div style="flex: 1;">
                        <label for="category" style="display: block; margin-bottom: 8px; font-weight: bold;">Category</label>
                        <select id="category" name="category" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo htmlspecialchars($category); ?>"><?php echo htmlspecialchars($category); ?></option>
                            <?php endforeach; ?>
                            <option value="new_category">Add New Category</option>
                        </select>
                        <input type="text" id="newCategory" name="new_category" placeholder="Enter new category" style="display: none; width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; margin-top: 10px;">
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="image" style="display: block; margin-bottom: 8px; font-weight: bold;">Image</label>
                    <input type="file" id="image" name="image" accept="image/*" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                </div>

                <div id="imagePreview" style="margin-bottom: 20px; display: none;">
                    <label style="display: block; margin-bottom: 8px; font-weight: bold;">Image Preview</label>
                    <img id="previewImg" src="/placeholder.svg" alt="Preview" style="max-width: 200px; max-height: 200px; border: 1px solid #ddd;">
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <button type="button" onclick="closeModal()" style="padding: 10px 20px; background-color: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer;">Cancel</button>
                    <button type="submit" id="submitBtn" name="add_dish" style="padding: 10px 20px; background-color: var(--primary-color); color: white; border: none; border-radius: 4px; cursor: pointer;">Add Dish</button>
                </div>
            </form>
        </div>
    </div>

    <div id="deleteModal" style="display: none; position: fixed; z-index: 1000; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); overflow: auto;">
        <div style="position: relative; background-color: white; margin: 20% auto; padding: 20px; width: 50%; max-width: 500px; border-radius: 8px; box-shadow: 0 4px 16px rgba(0,0,0,0.2); text-align: center;">
            <h3>Confirm Deletion</h3>
            <p id="deleteMessage">Are you sure you want to delete this dish?</p>
            <div style="margin-top: 20px; display: flex; justify-content: center; gap: 10px;">
                <a id="confirmDeleteBtn" href="#" style="padding: 10px 20px; background-color: var(--danger-color); color: white; text-decoration: none; border-radius: 4px;">Delete</a>
                <button onclick="closeDeleteModal()" style="padding: 10px 20px; background-color: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer;">Cancel</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const refreshBtn = document.getElementById('refreshPage');
            const addDishBtn = document.getElementById('showAddDishModal');
            const categorySelect = document.getElementById('category');
            const newCategoryInput = document.getElementById('newCategory');
            const dishForm = document.getElementById('dishForm');
            const imageInput = document.getElementById('image');
            const searchInput = document.getElementById('searchDish');
            const categoryFilter = document.getElementById('categoryFilter');
            const dishesContainer = document.getElementById('dishesContainer');

            refreshBtn.addEventListener('click', () => location.reload());

            addDishBtn.addEventListener('click', () => {
                resetDishForm();
                openModal('Add New Dish', 'add_dish', 'Add Dish');
            });

            categorySelect.addEventListener('change', function() {
                newCategoryInput.style.display = this.value === 'new_category' ? 'block' : 'none';
                newCategoryInput.required = this.value === 'new_category';
            });

            dishForm.addEventListener('submit', function(event) {
                if (categorySelect.value === 'new_category') {
                    const newCategory = newCategoryInput.value.trim();
                    if (newCategory === '') {
                        event.preventDefault();
                        alert('Please enter a category name');
                        return;
                    }

                    addNewCategoryOption(newCategory);
                    categorySelect.value = newCategory;
                }

                validateForm(event);
            });

            imageInput.addEventListener('change', handleImagePreview);
            searchInput.addEventListener('input', filterDishes);
            categoryFilter.addEventListener('change', filterDishes);

            setupModalCloseEvents();
            autoDismissNotifications();
            cleanUrlParameters();
        });

        function resetDishForm() {
            document.getElementById('dishForm').reset();
            document.getElementById('dishID').value = '';
            document.getElementById('currentImage').value = '';
            document.getElementById('imagePreview').style.display = 'none';
            document.getElementById('newCategory').style.display = 'none';
            document.getElementById('newCategory').required = false;
        }

        function openModal(title, btnName, btnText) {
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('submitBtn').name = btnName;
            document.getElementById('submitBtn').textContent = btnText;
            document.getElementById('dishModal').style.display = 'block';
        }

        function addNewCategoryOption(categoryName) {
            const categorySelect = document.getElementById('category');
            const option = document.createElement('option');
            option.value = categoryName;
            option.textContent = categoryName;
            categorySelect.insertBefore(option, categorySelect.options[categorySelect.options.length - 1]);
        }

        function handleImagePreview() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                    document.getElementById('imagePreview').style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        }

        function validateForm(event) {
            const name = document.getElementById('name').value.trim();
            const price = parseFloat(document.getElementById('price').value);
            const description = document.getElementById('description').value.trim();

            if (name === '' || name.length > 100) {
                event.preventDefault();
                alert('Dish name is required and must be less than 100 characters');
            } else if (price <= 0 || price > 9999.99) {
                event.preventDefault();
                alert('Price must be greater than 0 and less than 10,000');
            } else if (description.length > 500) {
                event.preventDefault();
                alert('Description must be less than 500 characters');
            }
        }

        function filterDishes() {
            const searchTerm = document.getElementById('searchDish').value.toLowerCase();
            const selectedCategory = document.getElementById('categoryFilter').value;
            const dishesContainer = document.getElementById('dishesContainer');

            let visibleDishes = 0;
            const categoryVisibility = {};

            document.querySelectorAll('.category-section').forEach(section => {
                categoryVisibility[section.getAttribute('data-category')] = false;
            });

            document.querySelectorAll('.dish-card').forEach(dish => {
                const dishName = dish.getAttribute('data-name').toLowerCase();
                const dishCategory = dish.getAttribute('data-category');

                const nameMatch = dishName.includes(searchTerm);
                const categoryMatch = selectedCategory === '' || dishCategory === selectedCategory;

                if (nameMatch && categoryMatch) {
                    dish.style.display = 'flex';
                    visibleDishes++;
                    categoryVisibility[dishCategory] = true;
                } else {
                    dish.style.display = 'none';
                }
            });

            document.querySelectorAll('.category-section').forEach(section => {
                const category = section.getAttribute('data-category');
                section.style.display = categoryVisibility[category] ? 'block' : 'none';
            });

            if (visibleDishes === 0) {
                let noResults = document.getElementById('noResults');
                if (!noResults) {
                    noResults = document.createElement('div');
                    noResults.id = 'noResults';
                    noResults.className = 'alert alert-info';
                    noResults.innerHTML = '<i class="fas fa-info-circle"></i> No dishes found matching your search.';
                    dishesContainer.parentNode.appendChild(noResults);
                }
                noResults.style.display = 'block';
            } else {
                const noResults = document.getElementById('noResults');
                if (noResults) {
                    noResults.style.display = 'none';
                }
            }
        }

        function closeModal() {
            document.getElementById('dishModal').style.display = 'none';
        }

        function editDish(dish) {
            resetDishForm();

            document.getElementById('dishID').value = dish.dishID;
            document.getElementById('name').value = dish.name;
            document.getElementById('description').value = dish.description;
            document.getElementById('price').value = dish.price;
            document.getElementById('category').value = dish.category;

            const imagePath = dish.image_url;
            document.getElementById('currentImage').value = imagePath;

            if (dish.image_url) {
                document.getElementById('previewImg').src = dish.image_url;
                document.getElementById('imagePreview').style.display = 'block';
            }

            openModal('Edit Dish', 'update_dish', 'Update Dish');
        }

        function confirmDelete(id, name) {
            document.getElementById('deleteMessage').textContent = `Are you sure you want to delete "${name}"?`;
            document.getElementById('confirmDeleteBtn').href = `dish_manager.php?delete=${id}`;
            document.getElementById('deleteModal').style.display = 'block';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }

        function setupModalCloseEvents() {
            window.onclick = function(event) {
                const dishModal = document.getElementById('dishModal');
                const deleteModal = document.getElementById('deleteModal');

                if (event.target == dishModal) {
                    closeModal();
                }

                if (event.target == deleteModal) {
                    closeDeleteModal();
                }
            };
        }

        function showNotification(message, type = 'success') {
            const existingAlerts = document.querySelectorAll('.alert');
            existingAlerts.forEach(alert => alert.remove());

            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type}`;
            alertDiv.innerHTML = `<i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle"></i> ${message}`;

            const contentWrapper = document.querySelector('.content-wrapper');
            contentWrapper.insertBefore(alertDiv, contentWrapper.firstChild);

            setTimeout(() => {
                alertDiv.style.opacity = '0';
                alertDiv.style.transition = 'opacity 0.5s ease';

                setTimeout(() => {
                    alert.remove();
                }, 500);
            }, 5000);
        }

        function autoDismissNotifications() {
            const alerts = document.querySelectorAll('.alert');
            if (alerts.length > 0) {
                setTimeout(() => {
                    alerts.forEach(alert => {
                        alert.style.opacity = '0';
                        alert.style.transition = 'opacity 0.5s ease';

                        setTimeout(() => {
                            alert.remove();
                        }, 500);
                    });
                }, 5000);
            }
        }

        function cleanUrlParameters() {
            if (window.location.href.includes('?success=') || window.location.href.includes('&success=')) {
                const url = new URL(window.location.href);
                url.searchParams.delete('success');
                window.history.replaceState({}, document.title, url);
            }
        }

        (function() {
            const style = document.createElement('style');
            style.textContent = `
.alert {
    transition: opacity 0.5s ease;
}
`;
            document.head.appendChild(style);
        })();
    </script>
</body>

</html>
