<?php
require_once 'header.php';
require_once 'config/constants.php';
require_once 'classes/Database.php';

$db = new Database();
$conn = $db->connection;
$services = require 'config/services.php';

$user_id = $_SESSION['user_id'];

// Get user's requests
$stmt = $conn->prepare("SELECT * FROM service_requests WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$requests = $stmt->get_result();
?>

<div class="dash-container">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px;">
        <h1 class="page-title" style="margin-bottom: 0;"><?php echo t('my_requests'); ?></h1>
        <a href="<?php echo $base_url; ?>/dashboard.php" style="background: rgba(255,255,255,0.1); color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: bold; border: 1px solid rgba(255,255,255,0.2); transition: 0.3s;">
            ← <?php echo t('back_to_dashboard') ?? 'Dashboard'; ?>
        </a>
    </div>

    <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
        <div style="background: rgba(39, 174, 96, 0.2); color: #2ecc71; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid rgba(39, 174, 96, 0.3); backdrop-filter: blur(10px);">
            ✅ <?php echo t('submit_success'); ?>
        </div>
    <?php endif; ?>

    <!-- Responsive Table Wrapper -->
    <div class="table-wrapper" style="overflow-x: auto;">
        <table style="min-width: 800px;">
            <thead>
                <tr>
                    <th><?php echo t('reference_no'); ?></th>
                    <th><?php echo t('service'); ?></th>
                    <th><?php echo t('submitted'); ?></th>
                    <th><?php echo t('status'); ?></th>
                    <th style="text-align: center;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($requests->num_rows > 0): ?>
                    <?php while($row = $requests->fetch_assoc()): ?>
                        <?php 
                            $s_key = $row['service_type'];
                            $s_title = $services[$s_key]['title'][$current_lang] ?? $s_key;
                            $status_key = $row['status'];
                            $status_color = STATUS_COLORS[$status_key] ?? '#333';
                        ?>
                        <tr>
                            <td style="font-weight: bold; color: #f1c40f;">
                                <?php echo htmlspecialchars($row['reference_no']); ?>
                            </td>
                            <td style="font-weight: 500;">
                                <?php echo $services[$s_key]['icon'] ?? ''; ?> 
                                <?php echo htmlspecialchars($s_title); ?>
                            </td>
                            <td style="color: #aaa; font-size: 14px;">
                                <?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?>
                            </td>
                            <td>
                                <span style="background: <?php echo $status_color; ?>; color: #fff; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block;">
                                    <?php echo t('status_' . $status_key); ?>
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <a href="<?php echo $base_url; ?>/request-details.php?id=<?php echo $row['id']; ?>" style="color: #e63946; text-decoration: none; font-weight: bold; font-size: 15px;">
                                    <?php echo t('view_details'); ?> →
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="padding: 40px; text-align: center; color: #888; font-size: 16px;">
                            <div style="font-size: 40px; margin-bottom: 10px;">📭</div>
                            <?php echo t('no_requests'); ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>