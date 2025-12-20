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

if (isset($_POST['ajax_action'])) {
    header('Content-Type: text/xml');
    echo '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
    echo '<response>';

    if ($_POST['ajax_action'] == 'add_item') {
        $name = $_POST['name'];
        $category = $_POST['category'];
        $quantity = floatval($_POST['quantity']);
        $unit = $_POST['unit'];
        $price = floatval($_POST['price']);

        if (isset($_POST['new_category']) && !empty($_POST['new_category'])) {
            $category = $_POST['new_category'];
        }

        $result = addStockItem($conn, $name, $category, $quantity, $unit, $price);

        echo '<status>' . ($result['success'] ? 'success' : 'error') . '</status>';
        echo '<message>' . htmlspecialchars($result['message']) . '</message>';

        echo getStockItemsXML($conn);
        echo getCategoriesXML($conn);
        echo getStockSummaryXML($conn);
    }

    else if ($_POST['ajax_action'] == 'update_quantity') {
        $id = intval($_POST['item_id']);
        $quantity = floatval($_POST['new_quantity']);

        $result = updateStockQuantity($conn, $id, $quantity);

        echo '<status>' . ($result['success'] ? 'success' : 'error') . '</status>';
        echo '<message>' . htmlspecialchars($result['message']) . '</message>';

        echo getStockItemsXML($conn);
        echo getStockSummaryXML($conn);
    }

    else if ($_POST['ajax_action'] == 'update_price') {
        $id = intval($_POST['item_id']);
        $price = floatval($_POST['new_price']);

        $result = updateStockPrice($conn, $id, $price);

        echo '<status>' . ($result['success'] ? 'success' : 'error') . '</status>';
        echo '<message>' . htmlspecialchars($result['message']) . '</message>';

        echo getStockItemsXML($conn);
        echo getStockSummaryXML($conn);
    }

    else if ($_POST['ajax_action'] == 'delete_item') {
        $id = intval($_POST['item_id']);

        $result = deleteStockItem($conn, $id);

        echo '<status>' . ($result['success'] ? 'success' : 'error') . '</status>';
        echo '<message>' . htmlspecialchars($result['message']) . '</message>';

        echo getStockItemsXML($conn);
        echo getCategoriesXML($conn);
        echo getStockSummaryXML($conn);
    }

    echo '</response>';
    $conn->close();
    exit();
}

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

function getRestaurantInfo($conn)
{
    return [
        'name' => 'AURALIS',
        'address' => 'rue amira mokhtar,Jijel'
    ];
}

function getStockItems($conn)
{
    $sql = "SELECT id, name, category, quantity, unit, last_updated, price, price_total FROM stock_items ORDER BY category, name";
    $result = $conn->query($sql);

    $items = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
    }

    return $items;
}

function getStockItemsXML($conn)
{
    $items = getStockItems($conn);

    $xml = '<stock_items>';
    foreach ($items as $item) {
        $xml .= '<item>';
        $xml .= '<id>' . $item['id'] . '</id>';
        $xml .= '<name>' . htmlspecialchars($item['name']) . '</name>';
        $xml .= '<category>' . htmlspecialchars($item['category']) . '</category>';
        $xml .= '<quantity>' . number_format($item['quantity'], 2) . '</quantity>';
        $xml .= '<unit>' . htmlspecialchars($item['unit']) . '</unit>';
        $xml .= '<price>' . number_format($item['price'], 2) . '</price>';
        $xml .= '<price_total>' . number_format($item['price_total'], 2) . '</price_total>';
        $xml .= '<last_updated>' . date('d M Y', strtotime($item['last_updated'])) . '</last_updated>';
        $xml .= '</item>';
    }
    $xml .= '</stock_items>';

    return $xml;
}

function getStockCategories($conn)
{
    $sql = "SELECT DISTINCT category FROM stock_items ORDER BY category";
    $result = $conn->query($sql);

    $categories = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row['category'];
        }
    }

    return $categories;
}

function getCategoriesXML($conn)
{
    $categories = getStockCategories($conn);

    $xml = '<categories>';
    foreach ($categories as $category) {
        $xml .= '<category>' . htmlspecialchars($category) . '</category>';
    }
    $xml .= '</categories>';

    return $xml;
}

function getStockSummaryXML($conn)
{
    $stockItems = getStockItems($conn);
    $categories = getStockCategories($conn);

    $xml = '<stock_summary>';

    $xml .= '<total_items>' . count($stockItems) . '</total_items>';

    $xml .= '<total_categories>' . count($categories) . '</total_categories>';

    $lowStockCount = 0;
    $totalInventoryValue = 0;
    foreach ($stockItems as $item) {
        if ($item['quantity'] < 10) $lowStockCount++;
        $totalInventoryValue += $item['price_total'];
    }
    $xml .= '<low_stock_items>' . $lowStockCount . '</low_stock_items>';
    $xml .= '<total_inventory_value>' . number_format($totalInventoryValue, 2) . '</total_inventory_value>';

    $xml .= '<category_counts>';
    $categoryCounts = [];
    foreach ($stockItems as $item) {
        if (!isset($categoryCounts[$item['category']])) {
            $categoryCounts[$item['category']] = 0;
        }
        $categoryCounts[$item['category']]++;
    }

    foreach ($categoryCounts as $category => $count) {
        $xml .= '<category_count>';
        $xml .= '<category_name>' . htmlspecialchars($category) . '</category_name>';
        $xml .= '<count>' . $count . '</count>';
        $xml .= '</category_count>';
    }
    $xml .= '</category_counts>';

    $xml .= '<recent_items>';
    $sortedItems = $stockItems;
    usort($sortedItems, function ($a, $b) {
        return strtotime($b['last_updated']) - strtotime($a['last_updated']);
    });

    $recentItems = array_slice($sortedItems, 0, 3);
    foreach ($recentItems as $item) {
        $xml .= '<recent_item>';
        $xml .= '<name>' . htmlspecialchars($item['name']) . '</name>';
        $xml .= '<last_updated>' . date('d M Y', strtotime($item['last_updated'])) . '</last_updated>';
        $xml .= '</recent_item>';
    }
    $xml .= '</recent_items>';

    $xml .= '</stock_summary>';

    return $xml;
}

function addStockItem($conn, $name, $category, $quantity, $unit, $price)
{
    $today = date('Y-m-d');

    $sql = "INSERT INTO stock_items (name, category, quantity, unit, last_updated, price) 
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return [
            'success' => false,
            'message' => 'Prepare failed: ' . $conn->error
        ];
    }

    $stmt->bind_param("ssdssd", $name, $category, $quantity, $unit, $today, $price);

    if ($stmt->execute()) {
        return [
            'success' => true,
            'message' => 'Item added successfully'
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Error adding item: ' . $stmt->error
        ];
    }
}

function updateStockQuantity($conn, $id, $quantity)
{
    $today = date('Y-m-d');

    $sql = "UPDATE stock_items SET quantity = ?, last_updated = ? WHERE id = ?";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return [
            'success' => false,
            'message' => 'Prepare failed: ' . $conn->error
        ];
    }

    $stmt->bind_param("dsi", $quantity, $today, $id);

    if ($stmt->execute()) {
        return [
            'success' => true,
            'message' => 'Quantity updated successfully'
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Error updating quantity: ' . $stmt->error
        ];
    }
}

function updateStockPrice($conn, $id, $price)
{
    $today = date('Y-m-d');

    $sql = "UPDATE stock_items SET price = ?, last_updated = ? WHERE id = ?";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return [
            'success' => false,
            'message' => 'Prepare failed: ' . $conn->error
        ];
    }

    $stmt->bind_param("dsi", $price, $today, $id);

    if ($stmt->execute()) {
        return [
            'success' => true,
            'message' => 'Price updated successfully'
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Error updating price: ' . $stmt->error
        ];
    }
}

function deleteStockItem($conn, $id)
{
    $sql = "DELETE FROM stock_items WHERE id = ?";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return [
            'success' => false,
            'message' => 'Prepare failed: ' . $conn->error
        ];
    }

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        return [
            'success' => true,
            'message' => 'Item deleted successfully'
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Error deleting item: ' . $stmt->error
        ];
    }
}

$managerInfo = getManagerInfo($conn, $_SESSION['user_id']);
$stockItems = getStockItems($conn);
$categories = getStockCategories($conn);
$restaurantInfo = getRestaurantInfo($conn);

$totalInventoryValue = 0;
foreach ($stockItems as $item) {
    $totalInventoryValue += $item['price_total'];
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AURALIS - Stock Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="stylemn.css">
    <link rel="stylesheet" href="stockstyle.css">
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
                <a href="dish_manager.php" class="nav-item">
                    <i class="fas fa-utensils"></i> Dish Management
                </a>
                <a href="employer.php" class="nav-item">
                    <i class="fas fa-users"></i> Employees
                </a>
                <a href="stock.php" class="nav-item active">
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
                    <h1 class="restaurant-title">Stock Management</h1>
                    <div style="display: flex; align-items: center;">
                        <div class="user-profile">
                            <div class="user-avatar">
                                <?php
                                $initials = $managerInfo ? strtoupper(substr($managerInfo['email'], 0, 1)) : '?';
                                echo $initials;
                                ?>
                            </div>
                            <div class="user-info">
                                <div class="user-name"><?php echo $managerInfo ? htmlspecialchars($managerInfo['emploName']) : 'Unknown User'; ?></div>
                                <div class="user-role"><?php echo $managerInfo ? htmlspecialchars(ucwords(str_replace('_', ' ', $managerInfo['role']))) : 'Unknown Role'; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div style="padding: 10px;">
                <div id="alertContainer" style="display: none;" class="alert">
                    <span id="alertMessage"></span>
                </div>

                <div class="stock-container">
                    <div class="stock-list">
                        <div class="section-header">
                            <h2 class="section-title">Inventory Items</h2>
                            <button class="btn btn-primary" onclick="showAddItemModal()">
                                <i class="fas fa-plus"></i> Add New Item
                            </button>
                        </div>

                        <table class="stock-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Quantity</th>
                                    <th>Unit</th>
                                    <th>Price/Unit</th>
                                    <th>Total Value</th>
                                    <th>Last Updated</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="stockTableBody">
                                <?php if (empty($stockItems)): ?>
                                    <tr>
                                        <td colspan="8" style="text-align: center;">No items found in stock.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($stockItems as $item): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                                            <td>
                                                <?php
                                                $categoryClass = 'other';
                                                if (strtolower($item['category']) === 'vegetables') {
                                                    $categoryClass = 'vegetable';
                                                } elseif (strtolower($item['category']) === 'meat') {
                                                    $categoryClass = 'meat';
                                                } elseif (strtolower($item['category']) === 'dairy') {
                                                    $categoryClass = 'dairy';
                                                }
                                                ?>
                                                <span class="badge badge-<?php echo $categoryClass; ?>">
                                                    <?php echo htmlspecialchars($item['category']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars(number_format($item['quantity'], 2)); ?></td>
                                            <td><?php echo htmlspecialchars($item['unit']); ?></td>
                                            <td>DA<?php echo htmlspecialchars(number_format($item['price'], 2)); ?></td>
                                            <td>DA<?php echo htmlspecialchars(number_format($item['price_total'], 2)); ?></td>
                                            <td><?php echo date('d M Y', strtotime($item['last_updated'])); ?></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button class="btn btn-sm btn-edit" onclick="showUpdateModal(<?php echo $item['id']; ?>, '<?php echo htmlspecialchars($item['name']); ?>', <?php echo $item['quantity']; ?>)">
                                                        <i class="fas fa-edit"></i> Qty
                                                    </button>
                                                    <button class="btn btn-sm btn-delete" onclick="showDeleteModal(<?php echo $item['id']; ?>, '<?php echo htmlspecialchars($item['name']); ?>')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="stock-actions">
                        <div class="section-header">
                            <h2 class="section-title">Stock Analytics</h2>
                        </div>

                        <div id="stockAnalytics">
                            <h3>Inventory Summary</h3>
                            <ul>
                                <li>Total Items: <span id="totalItems"><?php echo count($stockItems); ?></span></li>
                                <li>Categories: <span id="totalCategories"><?php echo count($categories); ?></span></li>
                                <li>Low Stock Items:
                                    <span id="lowStockItems">
                                        <?php
                                        $lowStockCount = 0;
                                        foreach ($stockItems as $item) {
                                            if ($item['quantity'] < 10) $lowStockCount++;
                                        }
                                        echo $lowStockCount;
                                        ?>
                                    </span>
                                </li>
                                <li>Total Inventory:
                                    <span id="totalInventoryValue">
                                        <?php echo number_format($totalInventoryValue, 2); ?>
                                    </span>
                                </li>
                            </ul>

                            <h3>Items by Category</h3>
                            <div id="categoryCountsContainer">
                                <?php
                                $categoryCounts = [];
                                foreach ($stockItems as $item) {
                                    if (!isset($categoryCounts[$item['category']])) {
                                        $categoryCounts[$item['category']] = 0;
                                    }
                                    $categoryCounts[$item['category']]++;
                                }

                                foreach ($categoryCounts as $category => $count) {
                                    echo "<div>{$category}: {$count} items</div>";
                                }
                                ?>
                            </div>

                            <h3>Last Updated Items</h3>
                            <ul id="recentItemsList">
                                <?php
                                $sortedItems = $stockItems;
                                usort($sortedItems, function ($a, $b) {
                                    return strtotime($b['last_updated']) - strtotime($a['last_updated']);
                                });

                                $recentItems = array_slice($sortedItems, 0, 3);
                                foreach ($recentItems as $item) {
                                    echo "<li>" . htmlspecialchars($item['name']) . " - " . date('d M Y', strtotime($item['last_updated'])) . "</li>";
                                }
                                ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="addItemModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add New Item</h3>
                <button class="close-modal" onclick="closeModal('addItemModal')">&times;</button>
            </div>
            <form id="addItemForm" onsubmit="submitAddItem(event)">
                <div class="form-group">
                    <label for="name">Item Name</label>
                    <input type="text" id="name" name="name" required>
                </div>

                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category" onchange="toggleNewCategory()">
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo htmlspecialchars($category); ?>"><?php echo htmlspecialchars($category); ?></option>
                        <?php endforeach; ?>
                        <option value="other">Add New Category...</option>
                    </select>
                </div>

                <div id="newCategorySection" class="form-group category-section">
                    <label for="new_category">New Category Name</label>
                    <input type="text" id="new_category" name="new_category">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="quantity">Quantity</label>
                        <input type="number" id="quantity" name="quantity" step="0.01" min="0" required>
                    </div>

                    <div class="form-group">
                        <label for="unit">Unit</label>
                        <select id="unit" name="unit">
                            <option value="kg">Kilogram (kg)</option>
                            <option value="g">Gram (g)</option>
                            <option value="l">Liter (l)</option>
                            <option value="ml">Milliliter (ml)</option>
                            <option value="pcs">Pieces (pcs)</option>
                            <option value="box">Box</option>
                            <option value="bottle">Bottle</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="price">Price per Unit</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" required>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-plus"></i> Add Item
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="updateModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Update Item Quantity</h3>
                <button class="close-modal" onclick="closeModal('updateModal')">&times;</button>
            </div>
            <form id="updateQuantityForm" onsubmit="submitUpdateQuantity(event)">
                <input type="hidden" id="update_item_id" name="item_id">

                <div class="form-group">
                    <label for="item_name">Item</label>
                    <input type="text" id="item_name" readonly>
                </div>

                <div class="form-group">
                    <label for="new_quantity">New Quantity</label>
                    <input type="number" id="new_quantity" name="new_quantity" step="0.01" min="0" required>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-save"></i> Update Quantity
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="priceModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Update Item Price</h3>
                <button class="close-modal" onclick="closeModal('priceModal')">&times;</button>
            </div>
            <form id="updatePriceForm" onsubmit="submitUpdatePrice(event)">
                <input type="hidden" id="price_item_id" name="item_id">

                <div class="form-group">
                    <label for="price_item_name">Item</label>
                    <input type="text" id="price_item_name" readonly>
                </div>

                <div class="form-group">
                    <label for="new_price">New Price per Unit</label>
                    <input type="number" id="new_price" name="new_price" step="0.01" min="0" required>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-save"></i> Update Price
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Delete Item</h3>
                <button class="close-modal" onclick="closeModal('deleteModal')">&times;</button>
            </div>
            <form id="deleteItemForm" onsubmit="submitDeleteItem(event)">
                <input type="hidden" id="delete_item_id" name="item_id">

                <div class="form-group">
                    <p>Are you sure you want to delete <strong id="delete_item_name"></strong>?</p>
                    <p style="color: #cc0000;">This action cannot be undone.</p>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-delete" style="width: 100%;">
                        <i class="fas fa-trash"></i> Delete Item
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleNewCategory() {
            const categorySelect = document.getElementById('category');
            const newCategorySection = document.getElementById('newCategorySection');

            if (categorySelect.value === 'other') {
                newCategorySection.style.display = 'block';
            } else {
                newCategorySection.style.display = 'none';
            }
        }

        function showAlert(message, type) {
            const alertContainer = document.getElementById('alertContainer');
            const alertMessage = document.getElementById('alertMessage');

            alertMessage.textContent = message;
            alertContainer.className = 'alert alert-' + type;
            alertContainer.style.display = 'block';

            setTimeout(function() {
                alertContainer.style.display = 'none';
            }, 5000);
        }

        function submitAddItem(event) {
            event.preventDefault();

            const form = document.getElementById('addItemForm');
            const formData = new FormData(form);
            formData.append('ajax_action', 'add_item');

            sendAjaxRequest(formData);
            closeModal('addItemModal');
            form.reset();
        }

        function submitUpdateQuantity(event) {
            event.preventDefault();

            const form = document.getElementById('updateQuantityForm');
            const formData = new FormData(form);
            formData.append('ajax_action', 'update_quantity');

            sendAjaxRequest(formData);
            closeModal('updateModal');
        }

        function submitDeleteItem(event) {
            event.preventDefault();

            const form = document.getElementById('deleteItemForm');
            const formData = new FormData(form);
            formData.append('ajax_action', 'delete_item');

            sendAjaxRequest(formData);
            closeModal('deleteModal');
        }

        function sendAjaxRequest(formData) {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'stock.php', true);

            xhr.onload = function() {
                if (this.status === 200) {
                    const xmlResponse = this.responseXML;
                    const status = xmlResponse.getElementsByTagName('status')[0].textContent;
                    const message = xmlResponse.getElementsByTagName('message')[0].textContent;

                    showAlert(message, status);

                    if (xmlResponse.getElementsByTagName('stock_items').length > 0) {
                        updateStockTable(xmlResponse);
                    }

                    if (xmlResponse.getElementsByTagName('categories').length > 0) {
                        updateCategoriesDropdown(xmlResponse);
                    }

                    if (xmlResponse.getElementsByTagName('stock_summary').length > 0) {
                        updateStockSummary(xmlResponse);
                    }
                }
            };

            xhr.onerror = function() {
                showAlert('An error occurred during the request', 'error');
            };

            xhr.send(formData);
        }

        function updateStockTable(xmlResponse) {
            const stockItems = xmlResponse.getElementsByTagName('item');
            const tableBody = document.getElementById('stockTableBody');

            tableBody.innerHTML = '';

            if (stockItems.length === 0) {
                const row = document.createElement('tr');
                row.innerHTML = '<td colspan="8" style="text-align: center;">No items found in stock.</td>';
                tableBody.appendChild(row);
                return;
            }

            for (let i = 0; i < stockItems.length; i++) {
                const item = stockItems[i];
                const id = item.getElementsByTagName('id')[0].textContent;
                const name = item.getElementsByTagName('name')[0].textContent;
                const category = item.getElementsByTagName('category')[0].textContent;
                const quantity = item.getElementsByTagName('quantity')[0].textContent;
                const unit = item.getElementsByTagName('unit')[0].textContent;
                const price = item.getElementsByTagName('price')[0].textContent;
                const priceTotal = item.getElementsByTagName('price_total')[0].textContent;
                const lastUpdated = item.getElementsByTagName('last_updated')[0].textContent;

                let categoryClass = 'other';
                if (category.toLowerCase() === 'vegetables') {
                    categoryClass = 'vegetable';
                } else if (category.toLowerCase() === 'meat') {
                    categoryClass = 'meat';
                } else if (category.toLowerCase() === 'dairy') {
                    categoryClass = 'dairy';
                }

                const row = document.createElement('tr');
                row.innerHTML = `
            <td>${name}</td>
            <td><span class="badge badge-${categoryClass}">${category}</span></td>
            <td>${quantity}</td>
            <td>${unit}</td>
            <td>DA${price}</td>
            <td>DA${priceTotal}</td>
            <td>${lastUpdated}</td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-sm btn-edit" onclick="showUpdateModal(${id}, '${name}', ${parseFloat(quantity)})">
                        <i class="fas fa-edit"></i> Qty
                    </button>
                    <button class="btn btn-sm btn-delete" onclick="showDeleteModal(${id}, '${name}')">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        `;

                tableBody.appendChild(row);
            }
        }

        function submitUpdatePrice(event) {
            event.preventDefault();

            const form = document.getElementById('updatePriceForm');
            const formData = new FormData(form);
            formData.append('ajax_action', 'update_price');

            sendAjaxRequest(formData);
            closeModal('priceModal');
        }

        function showPriceModal(id, name, price) {
            document.getElementById('price_item_id').value = id;
            document.getElementById('price_item_name').value = name;
            document.getElementById('new_price').value = price;
            document.getElementById('priceModal').style.display = 'flex';
        }

        function updateStockSummary(xmlResponse) {
            const summary = xmlResponse.getElementsByTagName('stock_summary')[0];

            document.getElementById('totalItems').textContent = summary.getElementsByTagName('total_items')[0].textContent;
            document.getElementById('totalCategories').textContent = summary.getElementsByTagName('total_categories')[0].textContent;
            document.getElementById('lowStockItems').textContent = summary.getElementsByTagName('low_stock_items')[0].textContent;
            document.getElementById('totalInventoryValue').textContent = summary.getElementsByTagName('total_inventory_value')[0].textContent;

            const categoryCounts = summary.getElementsByTagName('category_count');
            const categoryCountsContainer = document.getElementById('categoryCountsContainer');
            categoryCountsContainer.innerHTML = '';

            for (let i = 0; i < categoryCounts.length; i++) {
                const categoryName = categoryCounts[i].getElementsByTagName('category_name')[0].textContent;
                const count = categoryCounts[i].getElementsByTagName('count')[0].textContent;

                const div = document.createElement('div');
                div.textContent = `${categoryName}: ${count} items`;
                categoryCountsContainer.appendChild(div);
            }

            const recentItems = summary.getElementsByTagName('recent_item');
            const recentItemsList = document.getElementById('recentItemsList');
            recentItemsList.innerHTML = '';

            for (let i = 0; i < recentItems.length; i++) {
                const name = recentItems[i].getElementsByTagName('name')[0].textContent;
                const lastUpdated = recentItems[i].getElementsByTagName('last_updated')[0].textContent;

                const li = document.createElement('li');
                li.textContent = `${name} - ${lastUpdated}`;
                recentItemsList.appendChild(li);
            }
        }

        function updateCategoriesDropdown(xmlResponse) {
            const categoriesXml = xmlResponse.getElementsByTagName('category');
            const categorySelect = document.getElementById('category');

            const currentValue = categorySelect.value;

            while (categorySelect.options.length > 1) {
                categorySelect.remove(0);
            }

            for (let i = 0; i < categoriesXml.length; i++) {
                const category = categoriesXml[i].textContent;
                const option = document.createElement('option');
                option.value = category;
                option.textContent = category;

                categorySelect.insertBefore(option, categorySelect.options[categorySelect.options.length - 1]);
            }

            let found = false;
            for (let i = 0; i < categorySelect.options.length; i++) {
                if (categorySelect.options[i].value === currentValue) {
                    categorySelect.selectedIndex = i;
                    found = true;
                    break;
                }
            }

            if (!found && categorySelect.options.length > 0) {
                categorySelect.selectedIndex = 0;
            }

            toggleNewCategory();
        }

        function showAddItemModal() {
            document.getElementById('addItemModal').style.display = 'flex';
            document.getElementById('newCategorySection').style.display = 'none';
        }

        function showUpdateModal(id, name, quantity) {
            document.getElementById('update_item_id').value = id;
            document.getElementById('item_name').value = name;
            document.getElementById('new_quantity').value = quantity;
            document.getElementById('updateModal').style.display = 'flex';
        }

        function showDeleteModal(id, name) {
            document.getElementById('delete_item_id').value = id;
            document.getElementById('delete_item_name').innerText = name;
            document.getElementById('deleteModal').style.display = 'flex';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('newCategorySection').style.display = 'none';
        });
    </script>
