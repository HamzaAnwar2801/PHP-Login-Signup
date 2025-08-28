
<?php
require_once __DIR__ . '/config.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // validation
    if ($username === '' || $email === '' || $password === '' || $confirm === '') {
        $errors[] = 'All fields are required';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match';
    }
    if (strlen($username) < 3 || strlen($username) > 30) {
        $errors[] = 'Username must be 3–30 characters';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters';
    }

    // Check if username/email already exists
    if (empty($errors)) {
        $sql = "SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param('ss', $username, $email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $errors[] = 'Username or Email already exists';
            }
            $stmt->close();
        } else {
            $errors[] = 'Database error. Please try again later.';
        }
    }

    // Insert user with hashed password
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param('sss', $username, $email, $hash);
            if ($stmt->execute()) {
                // Redirect to login with success message
                header('Location: login.php?registered=1');
                exit;
            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
            $stmt->close();
        } else {
            $errors[] = 'Database error. Please try again later.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Signup</title>
    <link rel="stylesheet" href="styles.css" />
</head>
<body>
    <div class="container">
        <h1>Create Account</h1>
        <?php if (!empty($errors)): ?>
            <div class="alert error">
                <ul>
                    <?php foreach ($errors as $e): ?>
                        <li><?= h($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="john_doe" value="<?= h($_POST['username'] ?? '') ?>" required>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="john@example.com" value="<?= h($_POST['email'] ?? '') ?>" required>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="At least 6 characters" required>
            </div>

            <div class="field">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password" required>
            </div>

            <button type="submit" class="btn">Sign Up</button>
            <p class="muted">Already have an account? <a href="login.php">Log in</a></p>
        </form>
    </div>
</body>
</html>
