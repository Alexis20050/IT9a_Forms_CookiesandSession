<?php
require 'config.php';

$error = '';
$email = $_COOKIE['username'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        die('Invalid CSRF token');
    }

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $user = findUserByEmail($email);
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['user'] = $user['name'];
        $_SESSION['user_id'] = $user['id'];
        secureSession();
        setcookie('username', $email, time() + 3600, '/');
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid email or password.';
    }
}
include 'header.php';
?>
<div class="form-container">
    <h2><i class="fas fa-sign-in-alt"></i> Login</h2>
    <?php if ($error): ?><div class="error-message"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
        <div class="form-group">
            <label><i class="fas fa-envelope"></i> Email</label>
            <input type="email" name="email" placeholder="your.email@example.com" value="<?= htmlspecialchars($email) ?>" required>
        </div>
        <div class="form-group">
            <label><i class="fas fa-lock"></i> Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>
        <button type="submit" class="form-btn"><i class="fas fa-sign-in-alt"></i> Login</button>
        <p class="form-footer">Don't have an account? <a href="signup.php">Sign up</a></p>
    </form>
</div>
<?php include 'footer.php'; ?>