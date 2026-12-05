<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/constants.php';
require_once 'classes/Database.php';

$services = require 'config/services.php';
$serviceKey = $_GET['service'] ?? '';

if (!isset($services[$serviceKey])) {
    header("Location: dashboard.php");
    exit();
}

$service = $services[$serviceKey];
$current_lang = $_SESSION['lang'] ?? 'en';
$user_id = $_SESSION['user_id'];
$reference_no = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new Database();
    $conn = $db->connection;

    $prefix = strtoupper(substr($serviceKey, 0, 3));
    $reference_no = "GMC-" . $prefix . "-" . date("Y") . "-" . rand(1000, 9999);
    $form_json = json_encode($_POST, JSON_UNESCAPED_UNICODE);

    $stmt = $conn->prepare("INSERT INTO service_requests (user_id, service_type, reference_no, form_data, status) VALUES (?, ?, ?, ?, 'pending')");
    $stmt->bind_param("isss", $user_id, $serviceKey, $reference_no, $form_json);

    if (!$stmt->execute()) {
        $error = "Failed to submit request. Please try again.";
        $reference_no = '';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($service['title']['en']); ?> — GM Cargo & Logistics</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/3d-style.css">
    <style>
        /* --- Matching Dark Glass Form Theme --- */
        .dash-body .form-wrapper {
            background: rgba(15, 32, 39, 0.88) !important;
            backdrop-filter: blur(16px) !important;
            border: 1px solid rgba(255, 255, 255, 0.14) !important;
            border-radius: 18px !important;
            padding: 40px 38px !important;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45) !important;
            max-width: 820px;
            margin: 0 auto 50px;
        }

        .dash-body .form-group label {
            color: #f1c40f !important;
            font-size: 14.5px;
            font-weight: 700;
            margin-bottom: 9px;
            display: block;
        }

        .dash-body .form-group input,
        .dash-body .form-group select,
        .dash-body .form-group textarea {
            width: 100%;
            padding: 13px 16px !important;
            background: rgba(8, 18, 24, 0.65) !important;
            border: 1px solid rgba(255, 255, 255, 0.16) !important;
            border-radius: 9px !important;
            font-size: 15px !important;
            color: #ffffff !important;
            transition: all 0.25s ease;
        }

        .dash-body .form-group input::placeholder,
        .dash-body .form-group textarea::placeholder {
            color: #64748b !important;
        }

        .dash-body .form-group input:focus,
        .dash-body .form-group select:focus,
        .dash-body .form-group textarea:focus {
            border-color: #f1c40f !important;
            background: rgba(8, 18, 24, 0.9) !important;
            box-shadow: 0 0 0 3px rgba(241, 196, 15, 0.15) !important;
            outline: none;
        }

        .dash-body .form-group select option {
            background: #132833;
            color: #ffffff;
        }

        .dash-body .btn-submit {
            background: linear-gradient(135deg, #e63946 0%, #c82333 100%) !important;
            color: #ffffff !important;
            border: none !important;
            padding: 15px 30px !important;
            font-size: 16px !important;
            font-weight: 700 !important;
            border-radius: 10px !important;
            cursor: pointer;
            width: 100%;
            box-shadow: 0 8px 22px rgba(230, 57, 70, 0.35);
            transition: all 0.3s ease;
        }

        .dash-body .btn-submit:hover {
            background: linear-gradient(135deg, #ff4757 0%, #e63946 100%) !important;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .dash-body .form-wrapper { padding: 28px 20px !important; }
        }

        @media print {
            body * { visibility: hidden; }
            #printableMemo, #printableMemo * { visibility: visible; }
            #printableMemo { position: absolute; left: 0; top: 0; width: 100%; box-shadow: none !important; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="dash-body">

    <?php require_once 'header.php'; ?>

    <div class="dash-container">
        <a href="dashboard.php" class="no-print" style="color: #f1c40f; text-decoration: none; display: inline-block; margin-bottom: 20px; font-weight: 600;">
            ← Back to Dashboard
        </a>

        <?php if ($reference_no): ?>
            <!-- Print-Ready Confirmation Memo -->
            <div id="printableMemo" style="background:#ffffff; color:#1e293b; max-width:780px; margin:15px auto; border-radius:16px; overflow:hidden; box-shadow:0 18px 45px rgba(0,0,0,0.45);">
                <div style="background:linear-gradient(135deg, #123456, #1f4050); color:#fff; padding:25px 35px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:20px; border-bottom:5px solid #e63946;">
                    <div style="background:#fff; padding:10px 18px; border-radius:10px;">
                        <img src="assets/images/logo.png" alt="GM Cargo Logo" style="height:68px; width:auto; display:block;">
                    </div>
                    <div style="text-align:right; font-size:13.5px; line-height:1.65; color:#e2e8f0;">
                        <strong style="color:#f1c40f; font-size:17px; display:block; margin-bottom:3px;">GM Cargo & Logistics</strong>
                        Phone / WhatsApp: +880 1720-481734<br>
                        Email: info@gmcargo.com<br>
                        China ↔ Bangladesh Freight & Sourcing
                    </div>
                </div>

                <div style="background:#fffbeb; padding:24px 20px; text-align:center; border-bottom:2px dashed #f59e0b;">
                    <span style="display:block; font-size:12.5px; font-weight:700; color:#475569; text-transform:uppercase; letter-spacing:1.5px; margin-bottom:8px;">Booking Reference / Tracking Code</span>
                    <div style="display:inline-block; padding:10px 28px; background:#fff; border:2.5px solid #e63946; border-radius:10px; font-size:34px; font-weight:900; color:#e63946; letter-spacing:2px; box-shadow:0 5px 15px rgba(230,57,70,0.18);">
                        <?php echo htmlspecialchars($reference_no); ?>
                    </div>
                </div>

                <div style="padding:30px 35px;">
                    <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px; margin-bottom:22px; padding-bottom:16px; border-bottom:1px solid #e2e8f0; font-size:14.5px;">
                        <div>
                            <strong>Customer Name:</strong> <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Customer'); ?><br>
                            <strong>Service:</strong> <?php echo htmlspecialchars($service['title']['en']); ?>
                        </div>
                        <div style="text-align:right;">
                            <strong>Date:</strong> <?php echo date('d M, Y h:i A'); ?><br>
                            <strong>Status:</strong> <span style="color:#d97706; font-weight:700;">Pending / Processing</span>
                        </div>
                    </div>

                    <h3 style="color:#123456; margin-bottom:14px; font-size:17px;">
                        <i class="fas fa-file-invoice"></i> Complete Request Details
                    </h3>

                    <table style="width:100%; border-collapse:collapse; color:#1e293b;">
                        <?php foreach ($_POST as $k => $v): 
                            if ($k === 'submit' || trim((string)$v) === '') continue; 
                            $label = $service['fields'][$k]['label'][$current_lang] ?? ucwords(str_replace('_', ' ', $k));
                        ?>
                            <tr>
                                <th style="background:#f1f5f9; color:#123456; padding:12px 16px; border:1px solid #cbd5e1; width:38%; text-align:left; font-weight:700;"><?php echo htmlspecialchars($label); ?></th>
                                <td style="padding:12px 16px; border:1px solid #cbd5e1; color:#0f172a; font-weight:600;"><?php echo nl2br(htmlspecialchars(is_array($v) ? implode(', ', $v) : $v)); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>

                    <div class="no-print" style="text-align:center; margin-top:26px; display:flex; justify-content:center; gap:15px; flex-wrap:wrap;">
                        <button type="button" onclick="window.print()" style="background:#123456; color:#fff; border:none; padding:12px 24px; border-radius:8px; cursor:pointer; font-weight:700; font-size:14.5px;">
                            <i class="fas fa-print"></i> Print / Save PDF Memo
                        </button>
                        <a href="tracking.php" style="background:#e63946; color:#fff; text-decoration:none; padding:12px 24px; border-radius:8px; font-weight:700; font-size:14.5px;">
                            <i class="fas fa-search-location"></i> Track Status
                        </a>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- Service Request Form -->
            <div class="form-wrapper">
                <h2 style="color:#ffffff; font-size:28px; margin-bottom:8px;">
                    <?php echo $service['icon'] . ' ' . ($service['title'][$current_lang] ?? $service['title']['en']); ?>
                </h2>
                <p style="color:#94a3b8; font-size:14.5px; margin-bottom:26px;">
                    <?php echo $service['desc'][$current_lang] ?? $service['desc']['en']; ?>
                </p>

                <?php if ($error): ?>
                    <div style="background:rgba(230,57,70,0.2); border:1px solid #e63946; color:#ffb3b8; padding:12px 15px; border-radius:8px; margin-bottom:20px;">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label>Phone / WhatsApp Number *</label>
                        <input type="tel" name="phone_number" placeholder="e.g. +880 17XX-XXXXXX" required>
                    </div>

                    <?php if (!empty($service['fields'])): foreach ($service['fields'] as $fname => $finfo): ?>
                        <div class="form-group">
                            <label><?php echo htmlspecialchars($finfo['label'][$current_lang] ?? ucwords(str_replace('_', ' ', $fname))); ?></label>
                            <?php if (($finfo['type'] ?? 'text') === 'textarea'): ?>
                                <textarea name="<?php echo $fname; ?>" rows="4" required></textarea>
                            <?php elseif (($finfo['type'] ?? 'text') === 'select' && !empty($finfo['options'])): ?>
                                <select name="<?php echo $fname; ?>" required>
                                    <?php foreach ($finfo['options'] as $optVal => $optLabel): ?>
                                        <option value="<?php echo htmlspecialchars($optVal); ?>">
                                            <?php echo htmlspecialchars(is_array($optLabel) ? ($optLabel[$current_lang] ?? $optLabel['en']) : $optLabel); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php else: ?>
                                <input type="<?php echo htmlspecialchars($finfo['type'] ?? 'text'); ?>" name="<?php echo $fname; ?>" required>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; else: ?>
                        <div class="form-group">
                            <label>Request Details *</label>
                            <textarea name="details" rows="5" placeholder="Describe your requirements in detail..." required></textarea>
                        </div>
                    <?php endif; ?>

                    <button type="submit" name="submit" class="btn-submit">Submit Request & Generate Memo</button>
                </form>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>