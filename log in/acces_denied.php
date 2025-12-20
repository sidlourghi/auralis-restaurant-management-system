<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
        }

        .container {
            background-color: white;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            width: 400px;
        }

        h1 {
            color: #e74c3c;
        }

        p {
            color: #333;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            background-color: #3498db;
            color: white;
            padding: 10px 15px;
            border-radius: 3px;
            text-decoration: none;
            margin-top: 10px;
        }

        .btn:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Access Denied</h1>
        <p>You do not have permission to access this page.</p>
        
        <?php if (isset($_SESSION["role"])): ?>
            <p>Your current role is: <strong><?php echo htmlspecialchars($_SESSION["role"]); ?></strong></p>
            
            <?php 
            // Show appropriate redirect link based on user role
            switch($_SESSION["role"]) {
                case "chef":
                    echo '<a href="/headchef/index.html" class="btn">Go to Chef Dashboard</a>';
                    break;
                case "manager":
                    echo '<a href="/manager/manager.php" class="btn">Go to Manager Dashboard</a>';
                    break;
                case "waiter":
                    echo '<a href="/waiter/dashboard.php" class="btn">Go to Waiter Dashboard</a>';
                    break;
                case "client":
                    echo '<a href="/foodapp/" class="btn">Go to Customer Dashboard</a>';
                    break;
                case "delivery_guy":
                    echo '<a href="/delivery/dashboard.php" class="btn">Go to Delivery Dashboard</a>';
                    break;
                case "cashier":
                    echo '<a href="/cashier/dashboard.php" class="btn">Go to Cashier Dashboard</a>';
                    break;
                case "admin":
                    echo '<a href="/admin/dashboard.php" class="btn">Go to Admin Dashboard</a>';
                    break;
                default:
                    echo '<a href="/unified_login.php" class="btn">Back to Login</a>';
            }
            ?>
            
            <br>
            <a href="/logout.php" class="btn">Logout</a>
        <?php else: ?>
            <a href="/unified_login.php" class="btn">Back to Login</a>
        <?php endif; ?>
    </div>
</body>
</html>