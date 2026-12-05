<?php
require_once '../classes/Database.php';
$db = new Database();
$conn = $db->connection;

$msg = '';

// স্ট্যাটাস ও নোট আপডেট হ্যান্ডলার
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $req_id     = (int)$_POST['request_id'];
    $new_status = trim($_POST['status']);
    $admin_note = trim($_POST['admin_note'] ?? '');

    $upd = $conn->prepare("UPDATE service_requests SET status = ?, admin_note = ? WHERE id = ?");
    $upd->bind_param("ssi", $new_status, $admin_note, $req_id);
    if ($upd->execute()) {
        $log = $conn->prepare("INSERT INTO request_status_log (request_id, new_status, note) VALUES (?, ?, ?)");
        if ($log) {
            $log->bind_param("iss", $req_id, $new_status, $admin_note);
            $log->execute();
        }
        $msg = "Tracking status updated successfully!";
    }
}

// পরিসংখ্যান সংগ্রহ
$total_req   = $conn->query("SELECT COUNT(*) as c FROM service_requests")->fetch_assoc()['c'] ?? 0;
$pending_req = $conn->query("SELECT COUNT(*) as c FROM service_requests WHERE status = 'pending'")->fetch_assoc()['c'] ?? 0;
$process_req = $conn->query("SELECT COUNT(*) as c FROM service_requests WHERE status IN ('processing', 'in_transit')")->fetch_assoc()['c'] ?? 0;
$done_req    = $conn->query("SELECT COUNT(*) as c FROM service_requests WHERE status = 'completed'")->fetch_assoc()['c'] ?? 0;
$total_users = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'] ?? 0;

// সব রিকোয়েস্ট আনা
$requests = $conn->query("
    SELECT sr.*, u.name as customer_name, u.email as customer_email 
    FROM service_requests sr 
    LEFT JOIN users u ON sr.user_id = u.id 
    ORDER BY sr.created_at DESC
");

// ফোন নম্বর খুঁজে বের করার হেল্পার ফাংশন
function extractCustomerPhone(array $fdata): string {
    foreach ($fdata as $k => $v) {
        if (stripos((string)$k, 'phone') !== false || stripos((string)$k, 'whatsapp') !== false || stripos((string)$k, 'mobile') !== false) {
            $val = trim((string)(is_array($v) ? implode(', ', $v) : $v));
            if ($val !== '') return $val;
        }
    }
    return 'Not Provided';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Control Panel — GM Cargo & Logistics</title>
    <style>
        .stat-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 18px;
            margin-bottom: 30px;
        }
        .s-box {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 14px;
            padding: 20px;
        }
        .s-box span { font-size: 12.5px; color: #cbd5e1; text-transform: uppercase; letter-spacing: 0.8px; }
        .s-box h2 { font-size: 30px; margin-top: 6px; color: #f1c40f; }

        .req-card {
            background: rgba(15, 32, 39, 0.9);
            border: 1px solid rgba(255,255,255,0.14);
            border-radius: 14px;
            padding: 22px 26px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .req-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-bottom: 14px;
            margin-bottom: 14px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .phone-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(46, 204, 113, 0.16);
            border: 1px solid #2ecc71;
            color: #2ecc71;
            padding: 6px 14px;
            border-radius: 50px;
            font-weight: 800;
            font-size: 14.5px;
            text-decoration: none;
        }
        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px;
            background: rgba(0,0,0,0.28);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 16px;
        }
        .detail-item {
            font-size: 13.5px;
        }
        .detail-item strong {
            color: #f1c40f;
            display: block;
            font-size: 12px;
            text-transform: uppercase;
        }
        .detail-item span {
            color: #ffffff;
            font-weight: 600;
        }
        .control-bar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }
        .control-bar select, .control-bar input {
            background: rgba(0,0,0,0.5);
            border: 1px solid rgba(255,255,255,0.22);
            color: #fff;
            padding: 9px 12px;
            border-radius: 7px;
            font-size: 13.5px;
        }
        .btn-update {
            background: #2ecc71;
            color: #0f2027;
            border: none;
            padding: 9px 18px;
            border-radius: 7px;
            font-weight: 800;
            cursor: pointer;
        }
    </style>
</head>
<body class="admin-body">

    <?php require_once 'includes/admin-header.php'; ?>

    <div class="adm-container">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:22px; flex-wrap:wrap; gap:12px;">
            <h1 style="font-size:28px;">Admin Control Panel</h1>
            <a href="requests.php" style="background:#e63946; color:#fff; padding:10px 18px; border-radius:8px; text-decoration:none; font-weight:700;">
                Filter & Search All →
            </a>
        </div>

        <?php if ($msg): ?>
            <div style="background:rgba(46,204,113,0.2); border:1px solid #2ecc71; color:#a7f3d0; padding:12px 18px; border-radius:8px; margin-bottom:20px;">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>

        <div class="stat-cards">
            <div class="s-box"><span>Total Requests</span><h2><?php echo $total_req; ?></h2></div>
            <div class="s-box"><span>Pending</span><h2 style="color:#f39c12;"><?php echo $pending_req; ?></h2></div>
            <div class="s-box"><span>Processing / Transit</span><h2 style="color:#38bdf8;"><?php echo $process_req; ?></h2></div>
            <div class="s-box"><span>Completed</span><h2 style="color:#2ecc71;"><?php echo $done_req; ?></h2></div>
            <div class="s-box"><span>Users</span><h2 style="color:#a78bfa;"><?php echo $total_users; ?></h2></div>
        </div>

        <h2 style="color:#f1c40f; margin-bottom:18px; font-size:20px;">
            <i class="fas fa-list-alt"></i> All Customer Requests & Contact Details
        </h2>

        <?php if ($requests && $requests->num_rows > 0): while ($row = $requests->fetch_assoc()): 
            $fdata = json_decode($row['form_data'], true) ?? [];
            $phone = extractCustomerPhone($fdata);
            $cleanPhone = preg_replace('/[^0-9+]/', '', $phone);
        ?>
            <div class="req-card">
                <div class="req-top">
                    <div>
                        <span style="background:#e63946; color:#fff; padding:4px 10px; border-radius:6px; font-weight:800; font-size:14px; letter-spacing:0.8px;">
                            <?php echo htmlspecialchars($row['reference_no']); ?>
                        </span>
                        <strong style="margin-left:10px; font-size:17px; color:#fff;">
                            <?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $row['service_type']))); ?>
                        </strong>
                        <div style="font-size:13px; color:#94a3b8; margin-top:5px;">
                            Customer: <strong style="color:#fff;"><?php echo htmlspecialchars($row['customer_name'] ?? 'Guest'); ?></strong> 
                            (<?php echo htmlspecialchars($row['customer_email'] ?? ''); ?>) • 
                            <?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?>
                        </div>
                    </div>

                    <!-- Highlighted Customer Phone Number -->
                    <div>
                        <a href="tel:<?php echo htmlspecialchars($cleanPhone); ?>" class="phone-pill">
                            <i class="fas fa-phone-alt"></i> <?php echo htmlspecialchars($phone); ?>
                        </a>
                    </div>
                </div>

                <!-- Full Form Details including Phone Number -->
                <div class="details-grid">
                    <div class="detail-item" style="background:rgba(46,204,113,0.12); padding:8px 12px; border-radius:6px; border-left:3px solid #2ecc71;">
                        <strong>Customer Phone / WhatsApp</strong>
                        <span style="color:#2ecc71; font-size:15px;"><?php echo htmlspecialchars($phone); ?></span>
                    </div>

                    <?php foreach ($fdata as $k => $v): 
                        if ($k === 'submit' || trim((string)$v) === '') continue;
                        if (stripos((string)$k, 'phone') !== false || stripos((string)$k, 'whatsapp') !== false) continue;
                    ?>
                        <div class="detail-item">
                            <strong><?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $k))); ?></strong>
                            <span><?php echo htmlspecialchars(is_array($v) ? implode(', ', $v) : $v); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Status Update Control -->
                <form method="POST" class="control-bar">
                    <input type="hidden" name="request_id" value="<?php echo $row['id']; ?>">
                    <select name="status">
                        <option value="pending" <?= $row['status']=='pending'?'selected':'' ?>>Pending</option>
                        <option value="processing" <?= $row['status']=='processing'?'selected':'' ?>>Processing</option>
                        <option value="in_transit" <?= $row['status']=='in_transit'?'selected':'' ?>>In Transit</option>
                        <option value="completed" <?= $row['status']=='completed'?'selected':'' ?>>Completed / Delivered</option>
                        <option value="cancelled" <?= $row['status']=='cancelled'?'selected':'' ?>>Cancelled</option>
                    </select>
                    <input type="text" name="admin_note" value="<?php echo htmlspecialchars($row['admin_note'] ?? ''); ?>" placeholder="Write tracking status note..." style="flex:1; min-width:220px;">
                    <button type="submit" name="update_status" class="btn-update">Save & Update</button>
                </form>
            </div>
        <?php endwhile; else: ?>
            <div class="req-card" style="text-align:center; color:#cbd5e1;">No customer requests submitted yet.</div>
        <?php endif; ?>
    </div>

</body>
</html>