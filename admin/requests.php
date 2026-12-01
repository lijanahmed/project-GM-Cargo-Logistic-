<?php
require_once 'includes/admin-header.php';
require_once '../config/constants.php';
require_once '../classes/Database.php';

$db = new Database();
$conn = $db->connection;
$services = require '../config/services.php';

// Handle Status Update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $req_id = $_POST['request_id'];
    $new_status = $_POST['new_status'];
    $note = trim($_POST['admin_note']);
    
    // Get old status
    $old_stmt = $conn->prepare("SELECT status FROM service_requests WHERE id = ?");
    $old_stmt->bind_param("i", $req_id);
    $old_stmt->execute();
    $old_status = $old_stmt->get_result()->fetch_assoc()['status'];
    
    if ($old_status !== $new_status) {
        // 1. Update request table
        $upd = $conn->prepare("UPDATE service_requests SET status = ?, admin_note = ? WHERE id = ?");
        $upd->bind_param("ssi", $new_status, $note, $req_id);
        $upd->execute();
        
        // 2. Log status change
        $admin_id = $_SESSION['user_id'];
        $log = $conn->prepare("INSERT INTO request_status_log (request_id, old_status, new_status, changed_by, note) VALUES (?, ?, ?, ?, ?)");
        $log->bind_param("isssis", $req_id, $old_status, $new_status, $admin_id, $note);
        $log->execute();

        // 3. ==========================================
        // EMAIL NOTIFICATION TO CUSTOMER ON STATUS UPDATE
        // ==========================================
        $cust_stmt = $conn->prepare("SELECT u.email, u.name, r.reference_no FROM service_requests r JOIN users u ON r.user_id = u.id WHERE r.id = ?");
        $cust_stmt->bind_param("i", $req_id);
        $cust_stmt->execute();
        $cust_data = $cust_stmt->get_result()->fetch_assoc();

        if ($cust_data) {
            require_once '../classes/Mail.php';
            $mailer = new Mail();
            
            $subject = "Status Update for Request: " . $cust_data['reference_no'];
            $msg = "<h2>Hello " . htmlspecialchars($cust_data['name']) . ",</h2>";
            $msg .= "<p>The status of your request (<strong>" . $cust_data['reference_no'] . "</strong>) has been updated.</p>";
            $msg .= "<p>New Status: <strong style='color: " . (STATUS_COLORS[$new_status] ?? '#000') . ";'>" . (ALL_STATUSES[$new_status] ?? $new_status) . "</strong></p>";
            
            if ($note) {
                $msg .= "<p><strong>Admin Note:</strong> " . nl2br(htmlspecialchars($note)) . "</p>";
            }
            
            $msg .= "<p>You can view the full details from your dashboard.</p>";
            $msg .= "<p>Thank you,<br>GM Cargo & Logistics</p>";
            
            // Apnar Mail.php er function onujayi
            $mailer->sendCustomEmail($cust_data['email'], $cust_data['name'], $subject, $msg);
        }
        
        header("Location: requests.php?updated=1");
        exit();
    }
}

// Filters
$filter_service = $_GET['service'] ?? '';
$filter_status = $_GET['status'] ?? '';

$sql = "SELECT r.*, u.name as user_name FROM service_requests r JOIN users u ON r.user_id = u.id WHERE 1=1";
$params = [];
$types = "";

if ($filter_service) {
    $sql .= " AND r.service_type = ?";
    $params[] = $filter_service;
    $types .= "s";
}
if ($filter_status) {
    $sql .= " AND r.status = ?";
    $params[] = $filter_status;
    $types .= "s";
}

$sql .= " ORDER BY r.created_at DESC";
$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$requests = $stmt->get_result();
?>

<div class="dash-container">
    
    <?php if (isset($_GET['updated']) && $_GET['updated'] == 1): ?>
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            ✅ Status updated successfully!
        </div>
    <?php endif; ?>

    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; margin-bottom: 20px;">
        <h1 class="page-title">Manage Requests</h1>
        
        <!-- Filter Form -->
        <form method="GET" style="display: flex; gap: 10px;">
            <select name="service" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
                <option value="">All Services</option>
                <?php foreach($services as $k => $s): ?>
                    <option value="<?php echo $k; ?>" <?php echo ($filter_service === $k) ? 'selected' : ''; ?>>
                        <?php echo $s['title']['en']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <select name="status" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
                <option value="">All Status</option>
                <?php foreach(ALL_STATUSES as $k => $v): ?>
                    <option value="<?php echo $k; ?>" <?php echo ($filter_status === $k) ? 'selected' : ''; ?>>
                        <?php echo $v; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" style="background: #123456; color: #fff; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer;">Filter</button>
            <a href="requests.php" style="padding: 8px 15px; background: #ddd; color: #333; text-decoration: none; border-radius: 5px;">Clear</a>
        </form>
    </div>

    <div style="background: #fff; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; min-width: 800px;">
            <thead>
                <tr style="background: #1a1a2e; color: #fff;">
                    <th style="padding: 15px;">Ref No</th>
                    <th style="padding: 15px;">Customer</th>
                    <th style="padding: 15px;">Service</th>
                    <th style="padding: 15px;">Date</th>
                    <th style="padding: 15px;">Status</th>
                    <th style="padding: 15px; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $requests->fetch_assoc()): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px; font-weight: bold; color: #123456;"><?php echo $row['reference_no']; ?></td>
                        <td style="padding: 15px;"><?php echo htmlspecialchars($row['user_name']); ?></td>
                        <td style="padding: 15px;"><?php echo ucwords(str_replace('_', ' ', $row['service_type'])); ?></td>
                        <td style="padding: 15px; color: #666; font-size: 14px;"><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                        <td style="padding: 15px;">
                            <span style="background: <?php echo STATUS_COLORS[$row['status']] ?? '#333'; ?>; color: #fff; padding: 5px 10px; border-radius: 20px; font-size: 12px;">
                                <?php echo t('status_' . $row['status']); ?>
                            </span>
                        </td>
                        <td style="padding: 15px; text-align: center;">
                            <button onclick="openStatusModal(<?php echo $row['id']; ?>, '<?php echo $row['status']; ?>', '<?php echo htmlspecialchars(addslashes($row['admin_note'] ?? '')); ?>')" style="background: #e63946; color: #fff; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer;">
                                Update Status
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Status Update Modal (Simple JS) -->
<div id="statusModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: #fff; padding: 30px; border-radius: 12px; width: 90%; max-width: 500px;">
        <h3 style="color: #123456; margin-top: 0;">Update Request Status</h3>
        <form method="POST">
            <input type="hidden" name="request_id" id="modal_req_id">
            <input type="hidden" name="update_status" value="1">
            
            <div class="form-group">
                <label>New Status</label>
                <select name="new_status" id="modal_status" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc;">
                    <?php foreach(ALL_STATUSES as $k => $v): ?>
                        <option value="<?php echo $k; ?>"><?php echo $v; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Admin Note (Optional)</label>
                <textarea name="admin_note" id="modal_note" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc; height: 80px;"></textarea>
            </div>
            
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" onclick="closeModal()" style="background: #ddd; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">Cancel</button>
                <button type="submit" style="background: #123456; color: #fff; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function openStatusModal(id, currentStatus, note) {
    document.getElementById('modal_req_id').value = id;
    document.getElementById('modal_status').value = currentStatus;
    document.getElementById('modal_note').value = note;
    document.getElementById('statusModal').style.display = 'flex';
}
function closeModal() {
    document.getElementById('statusModal').style.display = 'none';
}
</script>

</body>
</html> 