<?php
require_once 'includes/admin-header.php';
require_once '../config/constants.php';
require_once '../classes/Database.php';

$db = new Database();
$conn = $db->connection;

// Stats
$total_users = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$total_requests = $conn->query("SELECT COUNT(*) as c FROM service_requests")->fetch_assoc()['c'];
$pending_requests = $conn->query("SELECT COUNT(*) as c FROM service_requests WHERE status='pending'")->fetch_assoc()['c'];

// Recent 5 requests
$recent = $conn->query("SELECT r.*, u.name as user_name FROM service_requests r JOIN users u ON r.user_id = u.id ORDER BY r.created_at DESC LIMIT 5");
?>

<div class="dash-container">
    <h1 class="page-title">Admin Dashboard</h1>

    <!-- Stats Cards -->
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px;">
        <div style="background: #fff; padding: 20px; border-radius: 8px; border-left: 4px solid #123456; box-shadow: 0 3px 10px rgba(0,0,0,0.05);">
            <h3 style="margin: 0; color: #666; font-size: 14px;">Total Users</h3>
            <p style="margin: 5px 0 0; font-size: 28px; font-weight: bold; color: #123456;"><?php echo $total_users; ?></p>
        </div>
        <div style="background: #fff; padding: 20px; border-radius: 8px; border-left: 4px solid #3498db; box-shadow: 0 3px 10px rgba(0,0,0,0.05);">
            <h3 style="margin: 0; color: #666; font-size: 14px;">Total Requests</h3>
            <p style="margin: 5px 0 0; font-size: 28px; font-weight: bold; color: #3498db;"><?php echo $total_requests; ?></p>
        </div>
        <div style="background: #fff; padding: 20px; border-radius: 8px; border-left: 4px solid #f39c12; box-shadow: 0 3px 10px rgba(0,0,0,0.05);">
            <h3 style="margin: 0; color: #666; font-size: 14px;">Pending Requests</h3>
            <p style="margin: 5px 0 0; font-size: 28px; font-weight: bold; color: #f39c12;"><?php echo $pending_requests; ?></p>
        </div>
    </div>

    <!-- Recent Requests Table -->
    <h2 style="color: #123456;">Recent Requests</h2>
    <div style="background: #fff; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); overflow: hidden; margin-top: 15px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #1a1a2e; color: #fff;">
                    <th style="padding: 15px;">Ref No</th>
                    <th style="padding: 15px;">Customer</th>
                    <th style="padding: 15px;">Service</th>
                    <th style="padding: 15px;">Status</th>
                    <th style="padding: 15px; text-align: center;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $recent->fetch_assoc()): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px; font-weight: bold; color: #123456;"><?php echo $row['reference_no']; ?></td>
                        <td style="padding: 15px;"><?php echo htmlspecialchars($row['user_name']); ?></td>
                        <td style="padding: 15px;"><?php echo ucwords(str_replace('_', ' ', $row['service_type'])); ?></td>
                        <td style="padding: 15px;">
                            <span style="background: <?php echo STATUS_COLORS[$row['status']] ?? '#333'; ?>; color: #fff; padding: 5px 10px; border-radius: 20px; font-size: 12px;">
                                <?php echo t('status_' . $row['status']); ?>
                            </span>
                        </td>
                        <td style="padding: 15px; text-align: center;">
                            <a href="<?php echo $base_url; ?>/request-details.php?id=<?php echo $row['id']; ?>" style="color: #e63946; font-weight: bold; text-decoration: none;">Manage →</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>