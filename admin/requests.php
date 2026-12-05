<?php
require_once '../classes/Database.php';
$db = new Database();
$conn = $db->connection;

$msg = '';

// স্ট্যাটাস ও নোট আপডেট
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_request'])) {
    $req_id = (int)$_POST['request_id'];
    $status = trim($_POST['status']);
    $note   = trim($_POST['admin_note'] ?? '');

    $stmt = $conn->prepare("UPDATE service_requests SET status = ?, admin_note = ? WHERE id = ?");
    $stmt->bind_param("ssi", $status, $note, $req_id);
    if ($stmt->execute()) {
        $log = $conn->prepare("INSERT INTO request_status_log (request_id, new_status, note) VALUES (?, ?, ?)");
        if ($log) {
            $log->bind_param("iss", $req_id, $status, $note);
            $log->execute();
        }
        $msg = "Booking updated successfully!";
    }
}

// রিকোয়েস্ট ডিলিট করা
if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    $conn->query("DELETE FROM service_requests WHERE id = $del_id");
    header("Location: requests.php?deleted=1");
    exit();
}

// ফিল্টার ও সার্চ
$search = trim($_GET['search'] ?? '');
$filter_status = trim($_GET['status'] ?? '');

$sql = "SELECT sr.*, u.name as customer_name, u.email as customer_email 
        FROM service_requests sr 
        LEFT JOIN users u ON sr.user_id = u.id WHERE 1=1";
$params = [];
$types = "";

if ($search !== '') {
    $sql .= " AND (sr.reference_no LIKE ? OR u.name LIKE ? OR sr.form_data LIKE ?)";
    $like = "%$search%";
    $params[] = $like; $params[] = $like; $params[] = $like;
    $types .= "sss";
}
if ($filter_status !== '') {
    $sql .= " AND sr.status = ?";
    $params[] = $filter_status;
    $types .= "s";
}
$sql .= " ORDER BY sr.created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$requests = $stmt->get_result();

// নির্দিষ্ট মেমো ডিটেইলস দেখা
$view_item = null;
if (isset($_GET['view'])) {
    $vid = (int)$_GET['view'];
    $vstmt = $conn->prepare("SELECT sr.*, u.name as customer_name, u.email as customer_email FROM service_requests sr LEFT JOIN users u ON sr.user_id = u.id WHERE sr.id = ?");
    $vstmt->bind_param("i", $vid);
    $vstmt->execute();
    $view_item = $vstmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage All Requests — Admin Panel</title>
    <style>
        .filter-bar {
            display: flex;
            gap: 12px;
            margin-bottom: 25px;
            flex-wrap: wrap;
            background: rgba(255,255,255,0.06);
            padding: 18px;
            border-radius: 12px;
        }
        .filter-bar input, .filter-bar select {
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.2);
            background: rgba(0,0,0,0.4);
            color: #fff;
            font-size: 14px;
        }
        .filter-bar button {
            background: #e63946;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
        }
        .card-box {
            background: rgba(15, 32, 39, 0.88);
            border: 1px solid rgba(255,255,255,0.14);
            border-radius: 14px;
            padding: 25px;
            overflow-x: auto;
            margin-bottom: 30px;
        }
        table { width: 100%; border-collapse: collapse; min-width: 900px; }
        th, td { padding: 13px; border-bottom: 1px solid rgba(255,255,255,0.08); text-align: left; font-size: 14px; }
        th { background: rgba(0,0,0,0.4); color: #f1c40f; }
    </style>
</head>
<body class="admin-body">

    <?php require_once 'includes/admin-header.php'; ?>

    <div class="adm-container">
        <h1 style="margin-bottom:20px;">Manage All Shipments & Service Requests</h1>

        <?php if ($msg || isset($_GET['deleted'])): ?>
            <div style="background:rgba(46,204,113,0.2); border:1px solid #2ecc71; color:#a7f3d0; padding:12px 18px; border-radius:8px; margin-bottom:20px;">
                <?php echo $msg ?: "Record deleted successfully."; ?>
            </div>
        <?php endif; ?>

        <?php if ($view_item): 
            $details = json_decode($view_item['form_data'], true) ?? [];
        ?>
            <!-- Full Memo Inspection & Control Box -->
            <div class="card-box" style="border: 2px solid #f1c40f;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                    <h2 style="color:#f1c40f;">Memo Details: <?php echo htmlspecialchars($view_item['reference_no']); ?></h2>
                    <a href="requests.php" style="color:#ff6b6b; text-decoration:none; font-weight:bold;">✕ Close</a>
                </div>
                <p style="margin-bottom:15px; color:#cbd5e1;">
                    <strong>Customer:</strong> <?php echo htmlspecialchars($view_item['customer_name'] ?? 'N/A'); ?> (<?php echo htmlspecialchars($view_item['customer_email'] ?? ''); ?>) | 
                    <strong>Service:</strong> <?php echo strtoupper($view_item['service_type']); ?>
                </p>
                <table style="min-width:100%; margin-bottom:20px; background:rgba(0,0,0,0.25);">
                    <?php foreach ($details as $k => $v): ?>
                        <tr>
                            <th style="width:35%;"><?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $k))); ?></th>
                            <td><?php echo nl2br(htmlspecialchars(is_array($v) ? implode(', ', $v) : $v)); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
                <form method="POST" style="display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
                    <input type="hidden" name="request_id" value="<?php echo $view_item['id']; ?>">
                    <select name="status" style="padding:10px; background:#0f2027; color:#fff; border:1px solid #f1c40f; border-radius:6px;">
                        <option value="pending" <?= $view_item['status']=='pending'?'selected':'' ?>>Pending</option>
                        <option value="processing" <?= $view_item['status']=='processing'?'selected':'' ?>>Processing</option>
                        <option value="in_transit" <?= $view_item['status']=='in_transit'?'selected':'' ?>>In Transit</option>
                        <option value="completed" <?= $view_item['status']=='completed'?'selected':'' ?>>Completed / Delivered</option>
                        <option value="cancelled" <?= $view_item['status']=='cancelled'?'selected':'' ?>>Cancelled</option>
                    </select>
                    <input type="text" name="admin_note" value="<?php echo htmlspecialchars($view_item['admin_note'] ?? ''); ?>" placeholder="Update note for customer tracking..." style="flex:1; min-width:240px; padding:10px; background:#0f2027; color:#fff; border:1px solid rgba(255,255,255,0.2); border-radius:6px;">
                    <button type="submit" name="update_request" style="background:#2ecc71; color:#0f2027; border:none; padding:10px 22px; border-radius:6px; font-weight:800; cursor:pointer;">Update Status</button>
                </form>
            </div>
        <?php endif; ?>

        <!-- Search & Filter -->
        <form method="GET" class="filter-bar">
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search Ref Code, Name, Phone..." style="flex:1; min-width:220px;">
            <select name="status">
                <option value="">All Statuses</option>
                <option value="pending" <?= $filter_status=='pending'?'selected':'' ?>>Pending</option>
                <option value="processing" <?= $filter_status=='processing'?'selected':'' ?>>Processing</option>
                <option value="in_transit" <?= $filter_status=='in_transit'?'selected':'' ?>>In Transit</option>
                <option value="completed" <?= $filter_status=='completed'?'selected':'' ?>>Completed</option>
                <option value="cancelled" <?= $filter_status=='cancelled'?'selected':'' ?>>Cancelled</option>
            </select>
            <button type="submit"><i class="fas fa-search"></i> Filter</button>
            <a href="requests.php" style="color:#cbd5e1; padding:10px; text-decoration:none;">Reset</a>
        </form>

        <!-- All Requests Table -->
        <div class="card-box">
            <table>
                <thead>
                    <tr>
                        <th>Tracking Code</th>
                        <th>Customer</th>
                        <th>Service Type</th>
                        <th>Status</th>
                        <th>Admin Note</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($requests->num_rows > 0): while ($r = $requests->fetch_assoc()): ?>
                        <tr>
                            <td><strong style="color:#ff6b6b;"><?php echo htmlspecialchars($r['reference_no']); ?></strong></td>
                            <td><?php echo htmlspecialchars($r['customer_name'] ?? 'Guest'); ?></td>
                            <td><?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $r['service_type']))); ?></td>
                            <td>
                                <span style="background:rgba(241,196,15,0.18); color:#f1c40f; padding:4px 10px; border-radius:20px; font-size:12px; font-weight:700;">
                                    <?php echo strtoupper($r['status']); ?>
                                </span>
                            </td>
                            <td style="color:#cbd5e1; font-size:13px;"><?php echo htmlspecialchars($r['admin_note'] ?: '—'); ?></td>
                            <td style="font-size:12.5px; color:#94a3b8;"><?php echo date('d M Y', strtotime($r['created_at'])); ?></td>
                            <td>
                                <a href="requests.php?view=<?php echo $r['id']; ?>" style="background:#3498db; color:#fff; padding:6px 12px; border-radius:6px; text-decoration:none; font-size:12.5px; font-weight:600;">
                                    Manage
                                </a>
                                <a href="requests.php?delete=<?php echo $r['id']; ?>" onclick="return confirm('Delete this booking permanently?')" style="background:#e63946; color:#fff; padding:6px 10px; border-radius:6px; text-decoration:none; font-size:12.5px; margin-left:5px;">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="7" style="text-align:center; padding:25px;">No matching requests found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>