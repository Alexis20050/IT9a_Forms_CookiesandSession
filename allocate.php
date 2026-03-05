<?php
require 'config.php';
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}
$message = '';
$rooms = getRooms();

if (isset($_GET['allocate'])) {
    $roomId = (int)$_GET['allocate'];
    foreach ($rooms as &$room) {
        if ($room['id'] === $roomId && $room['status'] === 'available') {
            $room['status'] = 'occupied';
            saveRooms($rooms);
            $message = "Room {$room['number']} booked successfully!";
            break;
        }
    }
    $rooms = getRooms();
}
include 'header.php';
?>
<div class="search-bar">
    <form>
        <div class="search-group">
            <label><i class="fas fa-map-marker-alt"></i> Destination</label>
            <input type="text" value="Dormitory City" readonly>
        </div>
        <div class="search-group">
            <label><i class="fas fa-calendar-alt"></i> Check-in</label>
            <input type="text" value="15 May 2025" readonly>
        </div>
        <div class="search-group">
            <label><i class="fas fa-calendar-alt"></i> Check-out</label>
            <input type="text" value="20 May 2025" readonly>
        </div>
        <div class="search-group">
            <label><i class="fas fa-user"></i> Guests</label>
            <input type="text" value="2 guests" readonly>
        </div>
        <button type="button" class="search-btn"><i class="fas fa-search"></i> Search</button>
    </form>
</div>

<?php if ($message): ?>
    <div class="success-message"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<h2 style="color:#003580; margin-bottom:20px;"><i class="fas fa-hotel"></i> Available rooms</h2>

<div class="room-grid">
    <?php foreach ($rooms as $room): ?>
        <div class="room-card">
            <div class="room-image">
                <img src="<?= htmlspecialchars($room['image']) ?>" alt="Room <?= $room['number'] ?>">
            </div>
            <div class="room-info">
                <div class="room-title">Room <?= htmlspecialchars($room['number']) ?></div>
                <div class="room-desc">Cozy dorm room with shared facilities, free WiFi.</div>
                <div class="room-price">$45 <span>/ night</span></div>
                <div class="room-status">
                    <?php if ($room['status'] === 'available'): ?>
                        <span class="available-badge"><i class="fas fa-check-circle"></i> Available</span>
                    <?php else: ?>
                        <span class="occupied-badge"><i class="fas fa-times-circle"></i> Occupied</span>
                    <?php endif; ?>
                </div>
                <?php if ($room['status'] === 'available'): ?>
                    <a href="?allocate=<?= $room['id'] ?>" class="btn-book"><i class="fas fa-book"></i> Book now</a>
                <?php else: ?>
                    <button class="btn-book" disabled><i class="fas fa-ban"></i> Unavailable</button>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php include 'footer.php'; ?>