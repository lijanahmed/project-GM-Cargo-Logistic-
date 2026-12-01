<?php
require_once 'header.php';
require_once 'config/constants.php';
require_once 'classes/Database.php';

$db = new Database();
$conn = $db->connection;
$services = require 'config/services.php';

$request_id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];

// Fetch request (Ensure the user owns it, or user is admin)
if ($_SESSION['user_role'] === 'admin') {
    $stmt = $conn->prepare("SELECT * FROM service_requests WHERE id = ?");
    $stmt->bind_param("i", $request_id);
} else {
    $stmt = $conn->prepare("SELECT * FROM service_requests WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $request_id, $user_id);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='dash-container'><h2>Request not found or access denied.</h2></div>";
    exit();
}

$request = $result->fetch_assoc();
$form_data = json_decode($request['form_data'], true) ?? [];
$service = $services[$request['service_type']] ?? null;

// Fetch attached files
$file_stmt = $conn->prepare("SELECT * FROM request_files WHERE request_id = ?");
$file_stmt->bind_param("i", $request_id);
$file_stmt->execute();
$files = $file_stmt->get_result();
$file_list = [];
while ($f = $files->fetch_assoc()) {
    $file_list[$f['field_name']][] = $f;
}

// Fetch status log
$log_stmt = $conn->prepare("SELECT * FROM request_status_log WHERE request_id = ? ORDER BY created_at ASC");
$log_stmt->bind_param("i", $request_id);
$log_stmt->execute();
$logs = $log_stmt->get_result();
?>

<div class="dash-container">
    <a href="<?php echo $base_url; ?>/my-requests.php" style="color: #666; text-decoration: none; font-size: 14px; margin-bottom: 20px; display: inline-block;">
        ← <?php echo t('back'); ?>
    </a>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1 class="page-title"><?php echo t('request_details'); ?></h1>
        <div>
            <span style="font-size: 14px; color: #666;">Ref: </span>
            <strong style="color: #123456; font-size: 18px;"><?php echo htmlspecialchars($request['reference_no']); ?></strong>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        
        <!-- Left Side: Form Data -->
        <div style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
            <h2 style="color: #123456; margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px;">
                <?php echo $service['icon'] ?? ''; ?> <?php echo $service['title'][$current_lang] ?? ''; ?>
            </h2>
            
            <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                <?php foreach ($form_data as $key => $value): ?>
                    <?php 
                        $label = $service['fields'][$key]['label'][$current_lang] ?? ucwords(str_replace('_', ' ', $key));
                    ?>
                    <tr style="border-bottom: 1px solid #f5f5f5;">
                        <td style="padding: 12px 0; width: 40%; color: #666; font-weight: bold;"><?php echo htmlspecialchars($label); ?></td>
                        <td style="padding: 12px 0; color: #123456;"><?php echo nl2br(htmlspecialchars($value)); ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <?php if (!empty($file_list)): ?>
                <h3 style="color: #123456; margin-top: 30px;"><?php echo t('attached_files'); ?></h3>
                <ul style="list-style: none; padding: 0;">
                    <?php foreach ($file_list as $field_name => $files): ?>
                        <?php foreach ($files as $file): ?>
                            <li style="margin-bottom: 10px; background: #f9f9f9; padding: 10px; border-radius: 6px; display: flex; justify-content: space-between; align-items: center;">
                                <span style="color: #333;">📎 <?php echo htmlspecialchars($file['original_name']); ?></span>
                                <a href="<?php echo $base_url . '/' . $file['file_path']; ?>" target="_blank" style="background: #123456; color: #fff; padding: 5px 15px; text-decoration: none; border-radius: 4px; font-size: 13px;">
                                    <?php echo t('download'); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <!-- Right Side: Status Timeline -->
        <div>
            <div style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                <h3 style="color: #123456; margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px;">
                    <?php echo t('status'); ?>
                </h3>
                
                <div style="margin-top: 20px; text-align: center; margin-bottom: 30px;">
                    <?php 
                        $current_status = $request['status'];
                        $status_color = STATUS_COLORS[$current_status] ?? '#333';
                    ?>
                    <span style="background: <?php echo $status_color; ?>; color: #fff; padding: 10px 20px; border-radius: 30px; font-weight: bold; font-size: 16px; display: inline-block;">
                        <?php echo t('status_' . $current_status); ?>
                    </span>
                </div>

                <h4 style="color: #666; font-size: 14px; margin-bottom: 15px;"><?php echo t('status_timeline'); ?></h4>
                
                <div style="border-left: 2px solid #eee; padding-left: 20px; position: relative;">
                    <?php if ($logs->num_rows > 0): ?>
                        <?php while($log = $logs->fetch_assoc()): ?>
                            <div style="margin-bottom: 20px; position: relative;">
                                <div style="position: absolute; left: -25px; top: 0; width: 10px; height: 10px; background: <?php echo STATUS_COLORS[$log['new_status']] ?? '#123456'; ?>; border-radius: 50%;"></div>
                                <strong style="color: #123456; display: block;"><?php echo t('status_' . $log['new_status']); ?></strong>
                                <span style="font-size: 12px; color: #999;"><?php echo date('d M Y, h:i A', strtotime($log['created_at'])); ?></span>
                                <?php if ($log['note']): ?>
                                    <p style="font-size: 13px; color: #666; margin: 5px 0 0;"><?php echo htmlspecialchars($log['note']); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div style="margin-bottom: 20px; position: relative;">
                            <div style="position: absolute; left: -25px; top: 0; width: 10px; height: 10px; background: #f39c12; border-radius: 50%;"></div>
                            <strong style="color: #123456; display: block;"><?php echo t('status_pending'); ?></strong>
                            <span style="font-size: 12px; color: #999;"><?php echo date('d M Y, h:i A', strtotime($request['created_at'])); ?></span>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
            
            <?php if ($request['admin_note']): ?>
                <div style="background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-top: 20px; border-left: 4px solid #e63946;">
                    <h4 style="color: #123456; margin-top: 0;"><?php echo t('admin_note'); ?></h4>
                    <p style="color: #666; font-size: 14px; line-height: 1.6;"><?php echo nl2br(htmlspecialchars($request['admin_note'])); ?></p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

</body>
</html>