<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DormBooking.com</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <div class="container">
            <a href="index.php" class="logo"><i class="fas fa-bed"></i> DormBooking.com</a>
            <div class="user-info">
                <?php if (isset($_SESSION['login']) && $_SESSION['login']): ?>
                    <span><i class="fas fa-user-circle"></i> <?= htmlspecialchars($_SESSION['user']) ?></span>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <?php else: ?>
                    <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="signup.php"><i class="fas fa-user-plus"></i> Sign up</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="main">