<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'manager') {
    header("Location: /log in/unified_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log("Form submitted: " . print_r($_POST, true));
    if (isset($_FILES['profile_image'])) {
        error_log("File uploaded: " . print_r($_FILES['profile_image'], true));
    }
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "resturant";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function getAllUsers($conn)
{
    $sql = "SELECT 
                u.userID, 
                u.email, 
                u.role,
                e.emploName,
                e.employeeID, 
                e.hireDate, 
                e.salary,
                e.image
            FROM employee e
            JOIN user u ON e.userID = u.userID
            WHERE role != 'client' AND role != 'admin'
            ORDER BY u.userID";

    $result = $conn->query($sql);
    return $result;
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

function updateEmployeeSalary($conn, $employeeID, $newSalary)
{
    try {
        $sql = "UPDATE employee SET salary = ? WHERE employeeID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("di", $newSalary, $employeeID);
        $result = $stmt->execute();

        if ($result) {
            return true;
        } else {
            return false;
        }
    } catch (Exception $e) {
        return false;
    }
}

if (isset($_POST['delete'])) {
    $userID = $_POST['userID'];

    try {
        $conn->begin_transaction();

        $checkOrdersSql = "SELECT COUNT(*) as order_count FROM orders WHERE userID = ?";
        $stmt = $conn->prepare($checkOrdersSql);
        $stmt->bind_param("i", $userID);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row['order_count'] > 0) {
            $deleteOrdersSql = "DELETE FROM orders WHERE userID = ?";
            $stmt = $conn->prepare($deleteOrdersSql);
            $stmt->bind_param("i", $userID);
            $stmt->execute();
        }

        $sql = "DELETE FROM employee WHERE userID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $userID);
        $stmt->execute();

        $sql = "DELETE FROM user WHERE userID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $userID);
        $stmt->execute();

        $conn->commit();

        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}

if (isset($_POST['update_salary'])) {
    $employeeID = $_POST['employeeID'];
    $newSalary = $_POST['new_salary'];

    if (updateEmployeeSalary($conn, $employeeID, $newSalary)) {
        echo "<div class='alert alert-success'>Salary updated successfully!</div>";
        echo "<script>setTimeout(function(){ window.location.href = '" . $_SERVER['PHP_SELF'] . "'; }, 1500);</script>";
    } else {
        echo "<div class='alert alert-danger'>Error updating salary.</div>";
    }
}

if (isset($_POST['add'])) {
    if (
        empty($_POST['email']) || empty($_POST['password']) || empty($_POST['emploName']) ||
        empty($_POST['role']) || empty($_POST['hireDate']) || empty($_POST['salary'])
    ) {
        echo "<div class='alert alert-danger'>All fields are required</div>";
    } else {
        $email    = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $name = $_POST['emploName'];
        $role     = $_POST['role'];
        $hireDate = $_POST['hireDate'];
        $salary   = $_POST['salary'];

        if ($role === 'manager') {
            $check = "SELECT COUNT(*) as manager_c from user where role = 'manager'";
            $rest = $conn->query($check);
            $row = $rest->fetch_assoc();

            if ($row['manager_c'] >= 2) {
                echo "<div class='alert alert-danger'>Maximum number of managers (2) already reached. Cannot add more managers.</div>";
                echo "<script>setTimeout(function(){ window.location.href = '" . $_SERVER['PHP_SELF'] . "'; }, 3000);</script>";
                exit;
            }
        }

        $imageData = null;

        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['profile_image']['name'];
            $ext = pathinfo($filename, PATHINFO_EXTENSION);

            if (in_array(strtolower($ext), $allowed)) {
                $imageData = file_get_contents($_FILES['profile_image']['tmp_name']);
            }
        }

        $conn->begin_transaction();

        try {
            $sql = "INSERT INTO user (email, password, role) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $email, $password, $role);
            $stmt->execute();
            $userID = $conn->insert_id;

            $sql = "INSERT INTO employee (userID, emploName, hireDate, salary, image) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            if ($imageData == null) {
                $imagept = "C:/xampp/htdocs/images/user.png";
                $imageData = file_get_contents($imagept);
            }
            $stmt->bind_param("issds", $userID, $name, $hireDate, $salary, $imageData);
            $stmt->send_long_data(4, $imageData);
            $stmt->execute();

            $conn->commit();
            echo "<div class='alert alert-success'>Employee added successfully!</div>";
            echo "<script>setTimeout(function(){ window.location.href = '" . $_SERVER['PHP_SELF'] . "'; }, 1500);</script>";
        } catch (Exception $e) {
            $conn->rollback();
            echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
        }
    }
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

function getCardBackgroundClass($role)
{
    $highlightRoles = ['Chef', 'Waiter'];
    return in_array($role, $highlightRoles) ? 'card-highlight' : '';
}

$restaurantInfo = getRestaurantInfo($conn);
$managerInfo = getManagerInfo($conn, $_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AURALIS - Employee Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="employer.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="container-fluid">
        <div class="row">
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
                    <a href="employer.php" class="nav-item active">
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

            <div class="main" id="second1">
                <nav class="navbar navbar-expand-lg navbar-light bg-white rounded-3" id="second2">
                    <div class="container-fluid">
                        <div class="navbar-brand">
                            <p class="nameEmp">Employees</p>
                        </div>
                        <div class="user-profile">
                            <div class="user-avatar">
                                <?php
                                $initials = $managerInfo ? strtoupper(substr($managerInfo['emploName'], 0, 1)) : '?';
                                echo $initials;
                                ?>
                            </div>
                            <div class="user-info">
                                <div class="user-name"><?php echo $managerInfo ? htmlspecialchars($managerInfo['emploName']) : 'Unknown User'; ?></div>
                                <div class="user-role"><?php echo $managerInfo ? htmlspecialchars(ucwords(str_replace('_', ' ', $managerInfo['role']))) : 'Unknown Role'; ?></div>
                            </div>
                        </div>
                    </div>
                </nav>

                <div class="container-main mb-4">
                    <div class="employee-controls">
                        <div class="search-wrapper">
                            <input type="search" id="searchInput" class="form-control search-box" placeholder="Search by name or role...">
                        </div>
                        <button class="btn add-employee-btn" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                            <i class="fas fa-plus me-2"></i> Add employee
                        </button>
                    </div>

                    <div class="row" id="employeeContainer">
                        <?php
                        $employees = getAllUsers($conn);
                        if ($employees->num_rows > 0) {
                            while ($user = $employees->fetch_assoc()) {
                                $roleDisplay = getRoleDisplayText($user['role']);
                                $cardBackgroundClass = getCardBackgroundClass($user['role']);
                                $profileImage = getEmployeeImage($user);

                                echo '<div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 employee-item">';
                                echo '<div class="employee-card ' . $cardBackgroundClass . '" data-role="' . $user['role'] . '" 
                                        data-id="' . $user['userID'] . '" 
                                        data-name="' . htmlspecialchars($user['emploName']) . '" 
                                        data-role="' . htmlspecialchars($roleDisplay) . '" 
                                        data-email="' . htmlspecialchars($user['email']) . '" 
                                        data-hire-date="' . htmlspecialchars($user['hireDate']) . '" 
                                        data-salary="' . htmlspecialchars($user['salary']) . '" 
                                        data-image="' . htmlspecialchars($profileImage) . '"
                                        data-employee-id="' . htmlspecialchars($user['employeeID']) . '">';
                                echo '<div class="employee-photo">';
                                echo '<img src="' . $profileImage . '" class="profile-image" alt="' . $user['emploName'] . '">';
                                echo '</div>';
                                echo '<div class="employee-info">';
                                echo '<div class="employee-name">' . $user['emploName'] . '</div>';
                                echo '<div class="employee-role">' . $roleDisplay . '</div>';
                                echo '</div>';
                                echo '<div class="employee-actions">';
                                echo '<form method="post" style="display:inline;">';
                                echo '<input type="hidden" name="employeeID" value="' . $user['employeeID'] . '">';
                                echo '<input type="hidden" name="userID" value="' . $user['userID'] . '">';
                                echo '<input type="hidden" name="role" value="' . $user['role'] . '">';
                                echo '<button type="submit" name="delete" class="delete-btn" onclick="event.stopPropagation(); return confirm(\'Are you sure you want to delete this employee?\')">';
                                echo '<i class="fas fa-trash"></i>';
                                echo '</button>';
                                echo '</form>';
                                echo '<button type="button" class="edit-salary-btn" onclick="event.stopPropagation(); openSalaryEditModal(' . $user['employeeID'] . ', \'' . $user['emploName'] . '\', ' . $user['salary'] . ')">';
                                echo '<i class="fas fa-money-bill-wave"></i>';
                                echo '</button>';
                                echo '</div>';
                                echo '<div class="salary-badge">DA ' . number_format($user['salary'], 2) . '</div>';
                                echo '</div>';
                                echo '</div>';
                            }
                        } else {
                            echo "<p class='text-center col-12'>No employees found.</p>";
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addEmployeeModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Employee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="emploName" class="form-label">Name</label>
                            <input type="text" class="form-control" id="emploName" name="emploName" required>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-control" id="role" name="role" required>
                                <option value="chef">Chef</option>
                                <option value="cashier">Cashier</option>
                                <option value="waiter">Waiter</option>
                                <option value="delivery_guy">Delivery Guy</option>
                                <option value="manager">Manager</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="hireDate" class="form-label">Hire Date</label>
                            <input type="date" class="form-control" id="hireDate" name="hireDate" required>
                        </div>
                        <div class="mb-3">
                            <label for="salary" class="form-label">Salary</label>
                            <input type="number" class="form-control" id="salary" name="salary" required>
                        </div>
                        <div class="mb-3">
                            <label for="profile_image" class="form-label">Profile Image</label>
                            <input type="file" class="form-control" id="profile_image" name="profile_image" accept="image/*" onchange="previewImage(this)">
                            <img id="image_preview" class="profile-image-preview">
                        </div>
                        <button type="submit" name="add" class="btn add-employee-btn w-100">Add Employee</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade employee-details-modal" id="employeeDetailsModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="employee-modal-header">
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="employee-modal-photo">
                        <img id="modal-employee-image" alt="Employee Photo">
                    </div>
                </div>
                <div class="employee-modal-body">
                    <h3 class="employee-modal-name" id="modal-employee-name"></h3>
                    <p class="employee-modal-role" id="modal-employee-role"></p>

                    <div class="employee-details mt-4">
                        <div class="employee-detail-item">
                            <span class="detail-label">Employee ID</span>
                            <span class="detail-value" id="modal-employee-id"></span>
                        </div>
                        <div class="employee-detail-item">
                            <span class="detail-label">Email</span>
                            <span class="detail-value" id="modal-employee-email"></span>
                        </div>
                        <div class="employee-detail-item">
                            <span class="detail-label">Hire Date</span>
                            <span class="detail-value" id="modal-employee-hire-date"></span>
                        </div>
                        <div class="employee-detail-item">
                            <span class="detail-label">Salary</span>
                            <span class="detail-value" id="modal-employee-salary"></span>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        <button type="button" class="btn add-employee-btn" id="edit-salary-in-modal-btn">
                            <i class="fas fa-money-bill-wave me-2"></i> Edit Salary
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editSalaryModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Employee Salary</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post">
                        <input type="hidden" id="edit_employee_id" name="employeeID">
                        <div class="text-center mb-4">
                            <h4 id="edit_employee_name" class="mb-3"></h4>
                            <div class="current-salary-display mb-3">
                                <span>Current Salary: </span>
                                <span id="current_salary" class="fw-bold"></span>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="salary_slider" class="form-label">Adjust Salary</label>
                            <input type="range" class="form-range" id="salary_slider" min="0" max="10000" step="100">
                            <div class="d-flex justify-content-between">
                                <span class="small text-muted">DA 0</span>
                                <span class="small text-muted">DA 10,0000</span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="new_salary" class="form-label">New Salary</label>
                            <div class="input-group">
                                <span class="input-group-text">DA </span>
                                <input type="number" class="form-control" id="new_salary" name="new_salary" required min="0" step="0.01">
                            </div>
                        </div>
                        <div class="text-center">
                            <button type="submit" name="update_salary" class="btn add-employee-btn w-100">Update Salary</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const employees = document.getElementsByClassName('employee-item');

            for (let i = 0; i < employees.length; i++) {
                const employeeName = employees[i].querySelector('.employee-name').innerText.toLowerCase();
                const employeeRole = employees[i].querySelector('.employee-role').innerText.toLowerCase();

                if (employeeName.includes(searchValue) || employeeRole.includes(searchValue)) {
                    employees[i].style.display = '';
                } else {
                    employees[i].style.display = 'none';
                }
            }
        });

        function previewImage(input) {
            const preview = document.getElementById('image_preview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
            }
        }

        document.querySelectorAll('.employee-card').forEach(card => {
            card.addEventListener('click', function(e) {
                if (e.target.closest('.delete-btn') || e.target.closest('.edit-salary-btn')) return;

                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const role = this.getAttribute('data-role');
                const email = this.getAttribute('data-email');
                const hireDate = this.getAttribute('data-hire-date');
                const salary = this.getAttribute('data-salary');
                const image = this.getAttribute('data-image');
                const employeeID = this.getAttribute('data-employee-id');

                document.getElementById('modal-employee-name').textContent = name;
                document.getElementById('modal-employee-role').textContent = role;
                document.getElementById('modal-employee-id').textContent = id;
                document.getElementById('modal-employee-email').textContent = email;
                document.getElementById('modal-employee-hire-date').textContent = hireDate;
                document.getElementById('modal-employee-salary').textContent = 'DA ' + parseFloat(salary).toFixed(2);
                document.getElementById('modal-employee-image').src = image;

                document.getElementById('edit-salary-in-modal-btn').onclick = function() {
                    openSalaryEditModal(employeeID, name, salary);
                };

                const employeeModal = new bootstrap.Modal(document.getElementById('employeeDetailsModal'));
                employeeModal.show();
            });
        });

        function openSalaryEditModal(employeeID, employeeName, currentSalary) {
            document.getElementById('edit_employee_id').value = employeeID;
            document.getElementById('edit_employee_name').textContent = employeeName;
            document.getElementById('current_salary').textContent = 'DA ' + parseFloat(currentSalary).toFixed(2);

            const salaryValue = parseFloat(currentSalary);
            document.getElementById('new_salary').value = salaryValue;

            const sliderMax = Math.max(100000, Math.ceil(salaryValue * 1.5 / 100) * 100);
            const slider = document.getElementById('salary_slider');
            slider.max = sliderMax;
            slider.value = salaryValue;

            document.querySelector('#salary_slider + .d-flex .text-muted:last-child').textContent = 'DA ' + sliderMax.toLocaleString();

            const salaryModal = new bootstrap.Modal(document.getElementById('editSalaryModal'));
            salaryModal.show();
        }

        document.getElementById('salary_slider').addEventListener('input', function() {
            document.getElementById('new_salary').value = this.value;
        });

        document.getElementById('new_salary').addEventListener('input', function() {
            const slider = document.getElementById('salary_slider');
            if (parseFloat(this.value) > parseFloat(slider.max)) {
                slider.max = Math.ceil(parseFloat(this.value) / 100) * 100;
                document.querySelector('#salary_slider + .d-flex .text-muted:last-child').textContent = 'DA ' + parseFloat(slider.max).toLocaleString();
            }
            slider.value = this.value;
        });
    </script>
</body>

</html>

<?php
$conn->close();
?>
