<?php
require 'config.php';
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}
$rooms = getRooms();
$total = count($rooms);
$available = count(array_filter($rooms, fn($r) => $r['status'] === 'available'));
$occupied = $total - $available;
include 'header.php';
?>
<div class="dashboard-cards">
    <div class="stat-card"><h3><i class="fas fa-door-open"></i> Total Rooms</h3><p><?= $total ?></p></div>
    <div class="stat-card"><h3><i class="fas fa-check-circle" style="color:#008009;"></i> Available</h3><p><?= $available ?></p></div>
    <div class="stat-card"><h3><i class="fas fa-times-circle" style="color:#c00;"></i> Occupied</h3><p><?= $occupied ?></p></div>
</div>
<div style="text-align:center; margin:30px 0;">
    <a href="allocate.php" class="btn-book" style="display:inline-block; width:auto; padding:12px 40px;"><i class="fas fa-search"></i> Find a room</a>
</div>
<?php include 'footer.php'; ?>