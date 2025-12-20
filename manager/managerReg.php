<?php
$host = 'localhost';
$db_name = 'resturant';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("ERROR: Could not connect. " . $e->getMessage());
}

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $errors = [];

    if (empty($name)) {
        $errors[] = "Full name is required";
    }

    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address";
    }

    if (empty($phone)) {
        $errors[] = "Phone number is required";
    }

    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM user WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "This email is already in use";
    }

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("INSERT INTO user (email, password, role) VALUES (?, ?, 'manager')");
            $stmt->execute([$email, $hashed_password]);
            $userID = $pdo->lastInsertId(); 

            $imagesrc = 'C:/xampp/htdocs/images/manager.png';
            $imagecont = file_get_contents($imagesrc);
            $stmt = $pdo->prepare("INSERT INTO employee (userID, emploName, hireDate, salary, image) VALUES (?, ?, CURDATE(), 0, ?)");
            $stmt->execute([$userID, $name, $imagecont]);
            $employeeID = $pdo->lastInsertId(); 

            $pdo->commit();


            $_SESSION['user_id'] = $userID;
            $_SESSION['role'] = 'manager';
            $_SESSION['success_message'] = "Registration successful. You can now log in.";

            header("Location: managerLog.php");
            exit();
        } catch (PDOException $e) {
            $pdo->rollBack();
            $errors[] = "An error occurred during registration: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Restaurant Manager Registration</title>
    <link rel="stylesheet" href="stylemn.css">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: var(--background-color);
            margin: 0;
            padding: 0;
        }

        .registration-container {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            padding: 30px;
            width: 400px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: var(--text-secondary);
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            box-sizing: border-box;
        }

        .btn-register {
            width: 100%;
            margin-top: 15px;
            padding: 10px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .error-message {
            color: var(--danger-color);
            margin-bottom: 15px;
            text-align: center;
        }

        .login-link {
            text-align: center;
            margin-top: 15px;
        }

        .login-link a {
            color: var(--primary-color);
            text-decoration: none;
        }

        .validation-error {
            color: var(--danger-color);
            font-size: 0.8em;
            position: absolute;
            bottom: -20px;
            left: 0;
        }

        .input-icon {
            position: absolute;
            right: 10px;
            top: 38px;
            color: var(--danger-color);
            display: none;
        }

        .password-strength {
            margin-top: 5px;
            font-size: 0.8em;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            margin-top: 0;
            color: var(--primary-color);
        }
    </style>
</head>

<body>
    <div class="registration-container">
        <h2>Restaurant Manager Registration</h2>

        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form id="registrationForm" method="post" action="">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required
                    value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>">
                <i class="input-icon">⚠️</i>
                <div class="validation-error" id="nameError"></div>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required
                    value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                <i class="input-icon">⚠️</i>
                <div class="validation-error" id="emailError"></div>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" required
                    value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>">
                <i class="input-icon">⚠️</i>
                <div class="validation-error" id="phoneError"></div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <i class="input-icon">⚠️</i>
                <div class="validation-error" id="passwordError"></div>
                <div id="passwordStrength" class="password-strength"></div>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
                <i class="input-icon">⚠️</i>
                <div class="validation-error" id="confirmPasswordError"></div>
            </div>

            <button type="submit" class="btn btn-primary btn-register">Register</button>
        </form>

        <div class="login-link">
            <p>Already have an account? <a href="managerLog.php">Login</a></p>
        </div>
    </div>
</body>

</html>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('registrationForm');
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('phone');
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirm_password');
        const passwordStrength = document.getElementById('passwordStrength');

        const inputs = [{
                input: nameInput,
                error: document.getElementById('nameError'),
                icon: nameInput.nextElementSibling
            },
            {
                input: emailInput,
                error: document.getElementById('emailError'),
                icon: emailInput.nextElementSibling
            },
            {
                input: phoneInput,
                error: document.getElementById('phoneError'),
                icon: phoneInput.nextElementSibling
            },
            {
                input: passwordInput,
                error: document.getElementById('passwordError'),
                icon: passwordInput.nextElementSibling
            },
            {
                input: confirmPasswordInput,
                error: document.getElementById('confirmPasswordError'),
                icon: confirmPasswordInput.nextElementSibling
            }
        ];

        function validateEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        function validatePhone(phone) {
            const phoneRegex = /^[0-9]{10,15}$/;
            return phoneRegex.test(phone.replace(/\s+/g, ''));
        }

        function calculatePasswordStrength(password) {
            let strength = 0;
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]+/)) strength++;
            if (password.match(/[A-Z]+/)) strength++;
            if (password.match(/[0-9]+/)) strength++;
            if (password.match(/[$@#&!]+/)) strength++;

            return strength;
        }

        function showError(input, errorElement, errorIcon, message) {
            input.style.borderColor = 'var(--danger-color)';
            errorElement.textContent = message;
            errorIcon.style.display = 'block';
        }

        function clearError(input, errorElement, errorIcon) {
            input.style.borderColor = 'var(--border-color)';
            errorElement.textContent = '';
            errorIcon.style.display = 'none';
        }

        nameInput.addEventListener('input', function() {
            const name = nameInput.value.trim();
            if (name.length < 2) {
                showError(nameInput, inputs[0].error, inputs[0].icon, 'Name must be at least 2 characters');
            } else {
                clearError(nameInput, inputs[0].error, inputs[0].icon);
            }
        });

        emailInput.addEventListener('input', function() {
            const email = emailInput.value.trim();
            if (!validateEmail(email)) {
                showError(emailInput, inputs[1].error, inputs[1].icon, 'Please enter a valid email address');
            } else {
                clearError(emailInput, inputs[1].error, inputs[1].icon);
            }
        });

        phoneInput.addEventListener('input', function() {
            const phone = phoneInput.value.trim();
            if (!validatePhone(phone)) {
                showError(phoneInput, inputs[2].error, inputs[2].icon, 'Please enter a valid phone number');
            } else {
                clearError(phoneInput, inputs[2].error, inputs[2].icon);
            }
        });

        passwordInput.addEventListener('input', function() {
            const password = passwordInput.value;
            const strengthScore = calculatePasswordStrength(password);

            passwordStrength.innerHTML = '';
            if (password.length > 0) {
                const strengthLabels = ['Very Weak', 'Weak', 'Moderate', 'Strong', 'Very Strong'];
                const strengthColors = ['red', 'orange', 'yellow', 'lightgreen', 'green'];

                passwordStrength.textContent = `Strength: ${strengthLabels[strengthScore]}`;
                passwordStrength.style.color = strengthColors[strengthScore];
            }

            if (password.length < 6) {
                showError(passwordInput, inputs[3].error, inputs[3].icon, 'Password must be at least 6 characters');
            } else {
                clearError(passwordInput, inputs[3].error, inputs[3].icon);
            }

            if (confirmPasswordInput.value !== password) {
                showError(confirmPasswordInput, inputs[4].error, inputs[4].icon, 'Passwords do not match');
            } else if (confirmPasswordInput.value) {
                clearError(confirmPasswordInput, inputs[4].error, inputs[4].icon);
            }
        });

        confirmPasswordInput.addEventListener('input', function() {
            const password = passwordInput.value;
            const confirmPassword = confirmPasswordInput.value;

            if (confirmPassword !== password) {
                showError(confirmPasswordInput, inputs[4].error, inputs[4].icon, 'Passwords do not match');
            } else {
                clearError(confirmPasswordInput, inputs[4].error, inputs[4].icon);
            }
        });

        form.addEventListener('submit', function(event) {
            let hasError = false;

            if (nameInput.value.trim().length < 2) {
                showError(nameInput, inputs[0].error, inputs[0].icon, 'Name must be at least 2 characters');
                hasError = true;
            }

            if (!validateEmail(emailInput.value.trim())) {
                showError(emailInput, inputs[1].error, inputs[1].icon, 'Please enter a valid email address');
                hasError = true;
            }

            if (!validatePhone(phoneInput.value.trim())) {
                showError(phoneInput, inputs[2].error, inputs[2].icon, 'Please enter a valid phone number');
                hasError = true;
            }

            if (passwordInput.value.length < 6) {
                showError(passwordInput, inputs[3].error, inputs[3].icon, 'Password must be at least 6 characters');
                hasError = true;
            }

            if (passwordInput.value !== confirmPasswordInput.value) {
                showError(confirmPasswordInput, inputs[4].error, inputs[4].icon, 'Passwords do not match');
                hasError = true;
            }

            if (hasError) {
                event.preventDefault();
            }
        });
    });
</script>
</body>

</html>