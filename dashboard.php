<?php
require_once 'header.php';
require_once 'config/constants.php';
require_once 'classes/Database.php';

$services = require 'config/services.php';
$db = new Database();
$conn = $db->connection;

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT status, COUNT(*) as count FROM service_requests WHERE user_id = ? GROUP BY status");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$stats = ['pending' => 0, 'processing' => 0, 'completed' => 0];
$total = 0;

while ($row = $result->fetch_assoc()) {
    $total += $row['count'];
    if ($row['status'] === 'pending' || $row['status'] === 'reviewing') {
        $stats['pending'] += $row['count'];
    } elseif ($row['status'] === 'processing') {
        $stats['processing'] += $row['count'];
    } elseif ($row['status'] === 'completed') {
        $stats['completed'] += $row['count'];
    }
}
?>

<div class="dash-container">
    
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
        <h1 class="page-title"><?php echo t('dashboard'); ?></h1>
        <a href="<?php echo $base_url; ?>/my-requests.php" style="background: #e63946; color: #fff; padding: 12px 25px; text-decoration: none; border-radius: 6px; font-weight: bold; transition: 0.3s;">
            <?php echo t('my_requests'); ?> →
        </a>
    </div>

    <!-- Quick Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <h3><?php echo t('total_requests'); ?></h3>
            <p><?php echo $total; ?></p>
        </div>
        <div class="stat-card" style="border-bottom-color: #f39c12;">
            <h3><?php echo t('pending_requests'); ?></h3>
            <p style="color: #f39c12;"><?php echo $stats['pending']; ?></p>
        </div>
        <div class="stat-card" style="border-bottom-color: #3498db;">
            <h3><?php echo t('processing_requests'); ?></h3>
            <p style="color: #3498db;"><?php echo $stats['processing']; ?></p>
        </div>
        <div class="stat-card" style="border-bottom-color: #27ae60;">
            <h3><?php echo t('completed_requests'); ?></h3>
            <p style="color: #27ae60;"><?php echo $stats['completed']; ?></p>
        </div>
    </div>

    <h2 style="color: #f1c40f; margin-bottom: 20px;"><?php echo t('choose_service'); ?></h2>

    <!-- Service Cards -->
    <div class="service-grid">
        <?php foreach ($services as $key => $service): ?>
            <?php 
                // Logistics er jonno notun page, baki gulo purono page
                $link = ($key === 'logistics') ? "logistics-booking.php" : "submit-request.php?service=" . $key;
            ?>
            <a href="<?php echo $base_url . '/' . $link; ?>" class="s-card">
                <span class="s-icon"><?php echo $service['icon']; ?></span>
                <div class="s-title"><?php echo $service['title'][$current_lang]; ?></div>
                <div class="s-desc"><?php echo $service['desc'][$current_lang]; ?></div>
            </a>
        <?php endforeach; ?>
    </div>

</div>

</body>
</html>