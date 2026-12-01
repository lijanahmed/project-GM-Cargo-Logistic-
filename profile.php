<?php
require_once 'header.php';
require_once 'classes/Database.php';

$db = new Database();
$conn = $db->connection;

$user_id = $_SESSION['user_id'];
$message = "";
$success = "";

// Handle Form Submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Update Profile
    if (isset($_POST['update_profile'])) {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        
        if (!empty($name) && !empty($email)) {
            $stmt = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            $stmt->bind_param("ssi", $name, $email, $user_id);
            
            if ($stmt->execute()) {
                $_SESSION['user_name'] = $name; // Update session
                $success = "Profile updated successfully!";
            } else {
                $message = "Failed to update profile. Email might be in use.";
            }
        } else {
            $message = "Name and Email cannot be empty.";
        }
    }
    
    // Update Password
    if (isset($_POST['update_password'])) {
        $current_pass = $_POST['current_password'];
        $new_pass = $_POST['new_password'];
        $confirm_pass = $_POST['confirm_password'];
        
        if ($new_pass === $confirm_pass) {
            // Verify current password
            $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            
            if (password_verify($current_pass, $user['password'])) {
                $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
                $upd = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $upd->bind_param("si", $new_hash, $user_id);
                if ($upd->execute()) {
                    $success = "Password changed successfully!";
                } else {
                    $message = "Failed to change password.";
                }
            } else {
                $message = "Current password is incorrect.";
            }
        } else {
            $message = "New passwords do not match.";
        }
    }
}

// Fetch current user data
$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_data = $stmt->get_result()->fetch_assoc();
?>

<div class="dash-container">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1 class="page-title"><?php echo t('profile'); ?></h1>
        <a href="<?php echo $base_url; ?>/dashboard.php" style="background: #e63946; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: bold;">
            ← <?php echo t('back'); ?>
        </a>
    </div>

    <?php if ($success): ?>
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
            ✅ <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <?php if ($message): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
            ❌ <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        
        <!-- Update Profile Info -->
        <div style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
            <h2 style="color: #123456; margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px;">Update Profile</h2>
            
            <form method="POST" style="margin-top: 20px;">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($user_data['name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($user_data['email']); ?>" required>
                </div>
                
                <button type="submit" name="update_profile" class="btn-submit">Save Changes</button>
            </form>
        </div>

        <!-- Update Password -->
        <div style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
            <h2 style="color: #123456; margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px;">Change Password</h2>
            
            <form method="POST" style="margin-top: 20px;">
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" required>
                </div>
                
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" required>
                </div>
                
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" required>
                </div>
                
                <button type="submit" name="update_password" class="btn-submit" style="background: #e63946;">Update Password</button>
            </form>
        </div>

    </div>
</div>

</body>
</html>