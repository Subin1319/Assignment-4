<?php

$fullname = $username = $email = $age = "";
$errors = [];
$passwordStrength = "";

// Check form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // -------- Full Name Validation --------
    $fullname = trim($_POST["fullname"]);
    if (empty($fullname)) {
        $errors['fullname'] = "Full Name is required.";
    } elseif (strlen($fullname) < 3) {
        $errors['fullname'] = "Full Name must be at least 3 characters.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $fullname)) {
        $errors['fullname'] = "Full Name can only contain letters and spaces.";
    }

    // -------- Username Validation --------
    $username = trim($_POST["username"]);
    if (empty($username)) {
        $errors['username'] = "Username is required.";
    } elseif (!preg_match("/^[a-zA-Z0-9_]{5,15}$/", $username)) {
        $errors['username'] = "Username must be 5-15 characters and alphanumeric with underscores.";
    }

    // -------- Email Validation --------
    $email = trim($_POST["email"]);
    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (strpos($email, " ") !== false) {
        $errors['email'] = "Email cannot contain spaces.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    // -------- Password Validation --------
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/", $password)) {
        $errors['password'] = "Password must be 8+ chars, contain uppercase, lowercase, and number.";
    }

    // Password Strength
    if (!empty($password)) {
        if (strlen($password) < 8) {
            $passwordStrength = "Weak";
        } elseif (preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/", $password)) {
            $passwordStrength = "Strong";
        } else {
            $passwordStrength = "Medium";
        }
    }

    // -------- Confirm Password Validation --------
    if ($confirm_password !== $password) {
        $errors['confirm_password'] = "Passwords do not match.";
    }

    // -------- Age Validation --------
    $age = trim($_POST["age"]);
    if (empty($age)) {
        $errors['age'] = "Age is required.";
    } elseif (!is_numeric($age)) {
        $errors['age'] = "Age must be a number.";
    } elseif ($age < 18 || $age > 100) {
        $errors['age'] = "Age must be between 18 and 100.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Secure Registration Form</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        label { display: block; margin-top: 10px; }
        .error { color: red; }
        .success-box {
            border: 1px solid green; padding: 15px; margin-top: 20px;
        }
    </style>
</head>
<body>

<h2>Secure Registration Form</h2>

<form method="POST" action="">

    <label>Full Name:</label>
    <input type="text" name="fullname" value="<?php echo htmlspecialchars($fullname); ?>">
    <p class="error"><?php echo $errors['fullname'] ?? ''; ?></p>

    <label>Username:</label>
    <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>">
    <p class="error"><?php echo $errors['username'] ?? ''; ?></p>

    <label>Email:</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
    <p class="error"><?php echo $errors['email'] ?? ''; ?></p>

    <label>Password:</label>
    <input type="password" name="password">
    <p>Password Strength: <strong><?php echo $passwordStrength; ?></strong></p>
    <p class="error"><?php echo $errors['password'] ?? ''; ?></p>

    <label>Confirm Password:</label>
    <input type="password" name="confirm_password">
    <p class="error"><?php echo $errors['confirm_password'] ?? ''; ?></p>

    <label>Age:</label>
    <input type="number" name="age" value="<?php echo htmlspecialchars($age); ?>">
    <p class="error"><?php echo $errors['age'] ?? ''; ?></p>

    <br>
    <button type="submit">Register</button>

</form>


<?php if ($_SERVER["REQUEST_METHOD"] === "POST" && empty($errors)): ?>
    <div class="success-box">
        <h3>Registration Successful</h3>
        <p><strong>Full Name:</strong> <?php echo htmlspecialchars($fullname); ?></p>
        <p><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
        <p><strong>Age:</strong> <?php echo htmlspecialchars($age); ?></p>
    </div>
<?php endif; ?>

</body>
</html>
