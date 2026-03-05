<?php
require 'config.php';

$error = '';
$name = $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        die('Invalid CSRF token');
    }

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    // Validations
    if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        // Check if email already exists
        if (findUserByEmail($email)) {
            $error = 'Email already registered.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            createUser($name, $email, $hashed);
            // Optionally log the user in immediately
            $_SESSION['login'] = true;
            $_SESSION['user'] = $name;
            $_SESSION['user_id'] = $newId; // we could return ID from createUser
            secureSession();
            setcookie('username', $email, time() + 3600, '/');
            header('Location: dashboard.php');
            exit;
        }
    }
}
include 'header.php';
?>
<div class="form-container">
    <h2><i class="fas fa-user-plus"></i> Sign up</h2>
    <?php if ($error): ?><div class="error-message"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
        <div class="form-group">
            <label><i class="fas fa-user"></i> Full name</label>
            <input type="text" name="name" placeholder="John Doe" value="<?= htmlspecialchars($name) ?>" required>
        </div>
        <div class="form-group">
            <label><i class="fas fa-envelope"></i> Email</label>
            <input type="email" name="email" placeholder="your.email@example.com" value="<?= htmlspecialchars($email) ?>" required>
        </div>
        <div class="form-group">
            <label><i class="fas fa-lock"></i> Password (min. 6 characters)</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>
        <div class="form-group">
            <label><i class="fas fa-lock"></i> Confirm password</label>
            <input type="password" name="confirm" placeholder="••••••••" required>
        </div>
        <button type="submit" class="form-btn"><i class="fas fa-user-plus"></i> Sign up</button>
        <p class="form-footer">Already have an account? <a href="login.php">Login</a></p>
    </form>
</div>
<?php include 'footer.php'; ?>