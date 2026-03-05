<?php
session_start();
if (isset($_SESSION['login'])) {
    header('Location: dashboard.php');
    exit;
}
include 'header.php';
?>
<div class="form-container">
    <h2>Welcome to DormBooking.com</h2>
    <p style="text-align:center; margin-bottom:30px;">Find and book the best dorm rooms</p>
    <a href="login.php"><button class="form-btn"><i class="fas fa-sign-in-alt"></i> Login</button></a>
    <br><br>
    <a href="signup.php"><button class="form-btn" style="background:#ffb700; color:#003580;"><i class="fas fa-user-plus"></i> Sign up</button></a>
</div>
<?php include 'footer.php'; ?>