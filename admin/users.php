<?php
require_once '../classes/Database.php';
$db = new Database();
$conn = $db->connection;

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_role'])) {
    $uid = (int)$_POST['user_id'];
    $new_role = $_POST['role'] === 'admin' ? 'admin' : 'customer';
    $stmt = $conn->prepare("UPDATE users SET role = ?, is_verified = 1 WHERE id = ?");
    $stmt->bind_param("si", $new_role, $uid);
    if ($stmt->execute()) {
        $msg = "User role updated successfully!";
    }
}

$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users — Admin Panel</title>
    <style>
        .card-box {
            background: rgba(15, 32, 39, 0.88);
            border: 1px solid rgba(255,255,255,0.14);
            border-radius: 14px;
            padding: 25px;
            overflow-x: auto;
        }
        table { width: 100%; border-collapse: collapse; min-width: 750px; }
        th, td { padding: 13px; border-bottom: 1px solid rgba(255,255,255,0.08); text-align: left; font-size: 14px; }
        th { background: rgba(0,0,0,0.4); color: #f1c40f; }
    </style>
</head>
<body class="admin-body">

    <?php require_once 'includes/admin-header.php'; ?>

    <div class="adm-container">
        <h1 style="margin-bottom:20px;">Manage Registered Users & Admins</h1>

        <?php if ($msg): ?>
            <div style="background:rgba(46,204,113,0.2); border:1px solid #2ecc71; color:#a7f3d0; padding:12px 18px; border-radius:8px; margin-bottom:20px;">
                <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>

        <div class="card-box">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Verified</th>
                        <th>Current Role</th>
                        <th>Control Role</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($users && $users->num_rows > 0): while ($u = $users->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $u['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($u['name'] ?? 'N/A'); ?></strong></td>
                            <td><?php echo htmlspecialchars($u['email'] ?? 'N/A'); ?></td>
                            <td>
                                <?php echo !empty($u['is_verified']) ? '<span style="color:#2ecc71;">✔ Verified</span>' : '<span style="color:#f39c12;">Pending</span>'; ?>
                            </td>
                            <td>
                                <span style="background: <?= ($u['role']??'')=='admin'?'#e63946':'#3498db' ?>; color:#fff; padding:4px 10px; border-radius:20px; font-size:12px; font-weight:bold;">
                                    <?php echo strtoupper($u['role'] ?? 'customer'); ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" style="display:flex; gap:8px;">
                                    <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                    <select name="role" style="padding:6px 10px; background:#0f2027; color:#fff; border:1px solid rgba(255,255,255,0.2); border-radius:6px;">
                                        <option value="customer" <?= ($u['role']??'')=='customer'?'selected':'' ?>>Customer</option>
                                        <option value="admin" <?= ($u['role']??'')=='admin'?'selected':'' ?>>Admin</option>
                                    </select>
                                    <button type="submit" name="change_role" style="background:#f1c40f; color:#0f2027; border:none; padding:6px 14px; border-radius:6px; font-weight:700; cursor:pointer;">Apply</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="6" style="text-align:center; padding:20px;">No registered users found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>