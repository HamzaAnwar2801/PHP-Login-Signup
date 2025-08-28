
<?php
require_once __DIR__ . '/config.php';

$errors = [];
$registered = isset($_GET['registered']) ? true : false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? ''); // username or email
    $password = $_POST['password'] ?? '';

    if ($identifier === '' || $password === '') {
        $errors[] = 'All fields are required';
    }

    if (empty($errors)) {
        // Try to fetch by email first, else username
        $sql = "SELECT id, username, email, password FROM users WHERE email = ? OR username = ? LIMIT 1";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param('ss', $identifier, $identifier);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header('Location: dashboard.php');
                exit;
            } else {
                $errors[] = 'Incorrect username/email or password';
            }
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
    <title>Login</title>
    <link rel="stylesheet" href="styles.css" />
</head>
<body>
    <div class="container">
        <h1>Welcome Back</h1>

        <?php if ($registered): ?>
            <div class="alert success">Registration successful. Please log in.</div>
        <?php endif; ?>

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
                <label for="identifier">Email or Username</label>
                <input type="text" id="identifier" name="identifier" placeholder="john@example.com or john_doe" value="<?= h($_POST['identifier'] ?? '') ?>" required>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Your password" required>
            </div>

            <button type="submit" class="btn">Login</button>
            <p class="muted">New user? <a href="signup.php">Create an account</a></p>
        </form>
    </div>
</body>
</html>
