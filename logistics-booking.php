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

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'Customer';
$reference_no = '';
$error = '';
$submitted_data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new Database();
    $conn = $db->connection;

    $cargo_method = trim($_POST['cargo_method'] ?? '');
    $route        = trim($_POST['route'] ?? '');
    $travel_date  = trim($_POST['travel_date'] ?? '');
    $weight       = trim($_POST['weight'] ?? '');
    $product_type = trim($_POST['product_type'] ?? '');
    $phone_number = trim($_POST['phone_number'] ?? '');
    $notes        = trim($_POST['notes'] ?? '');

    if (empty($cargo_method) || empty($route) || empty($phone_number) || empty($product_type)) {
        $error = "Please fill in all required fields including Cargo Method, Route, Phone Number, and Product Type.";
    } else {
        $reference_no = "GMC-CRG-" . date("Y") . "-" . rand(1000, 9999);

        $submitted_data = [
            'Cargo Method'         => $cargo_method,
            'Route (Destination)'  => $route,
            'Phone / WhatsApp'     => $phone_number,
            'Expected Travel Date' => $travel_date ?: 'N/A',
            'Product Weight (KG)'  => $weight ? $weight . ' KG' : 'N/A',
            'Product Description'  => $product_type,
            'Special Notes'        => $notes ?: 'None'
        ];

        $form_json = json_encode($submitted_data, JSON_UNESCAPED_UNICODE);

        $stmt = $conn->prepare("INSERT INTO service_requests (user_id, service_type, reference_no, form_data, status) VALUES (?, 'logistics', ?, ?, 'pending')");
        $stmt->bind_param("iss", $user_id, $reference_no, $form_json);

        if (!$stmt->execute()) {
            $error = "Booking failed. Please try again.";
            $reference_no = '';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Your Cargo — GM Cargo & Logistics</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/3d-style.css">
    <style>
        /* --- Dark Glass Form Theme (Overrides white background from 3d-style.css) --- */
        .dash-body .form-wrapper {
            background: rgba(15, 32, 39, 0.92) !important;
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

        .cargo-methods-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 10px;
        }

        .cargo-card .card-content {
            background: rgba(255, 255, 255, 0.05) !important;
            border: 2px solid rgba(255, 255, 255, 0.12) !important;
            border-radius: 12px !important;
            padding: 20px 14px !important;
            text-align: center;
            transition: all 0.25s ease;
        }

        .cargo-card:hover .card-content {
            background: rgba(255, 255, 255, 0.09) !important;
            border-color: rgba(241, 196, 15, 0.45) !important;
        }

        .cargo-card input[type="radio"]:checked + .card-content {
            background: rgba(230, 57, 70, 0.18) !important;
            border-color: #e63946 !important;
            box-shadow: 0 8px 24px rgba(230, 57, 70, 0.28) !important;
        }

        .cargo-card .card-content i {
            font-size: 28px;
            margin-bottom: 10px;
            display: block;
        }

        .cargo-card .card-content strong {
            color: #ffffff !important;
            font-size: 16px;
            display: block;
        }

        .cargo-card .card-content p {
            color: #cbd5e1 !important;
            font-size: 12.5px;
            margin-top: 4px;
        }

        .dash-body .form-group input,
        .dash-body .form-group select,
        .dash-body .form-group textarea {
            width: 100%;
            padding: 13px 16px !important;
            background: rgba(8, 18, 24, 0.75) !important;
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
            background: rgba(8, 18, 24, 0.95) !important;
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
            .cargo-methods-grid { grid-template-columns: 1fr; }
            .dash-body .form-wrapper { padding: 28px 20px !important; }
        }

        /* --- Print-Ready Confirmation Memo Styles --- */
        .memo-box {
            max-width: 780px;
            margin: 15px auto;
            background: #ffffff;
            color: #1e293b;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.45);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .memo-top {
            background: linear-gradient(135deg, #123456 0%, #1f4050 100%);
            color: #ffffff;
            padding: 25px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            border-bottom: 5px solid #e63946;
        }
        .memo-logo-wrap {
            background: #ffffff;
            padding: 10px 18px;
            border-radius: 10px;
        }
        .memo-logo-wrap img {
            height: 68px;
            width: auto;
            display: block;
        }
        .memo-company-info {
            text-align: right;
            font-size: 13.5px;
            line-height: 1.65;
            color: #e2e8f0;
        }
        .memo-company-info strong {
            color: #f1c40f;
            font-size: 17px;
            display: block;
            margin-bottom: 3px;
        }
        .memo-code-area {
            background: #fffbeb;
            border-bottom: 2px dashed #f59e0b;
            padding: 24px 20px;
            text-align: center;
        }
        .memo-code-area span {
            display: block;
            font-size: 12.5px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #475569;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .memo-big-code {
            display: inline-block;
            font-size: 34px;
            font-weight: 900;
            color: #e63946;
            letter-spacing: 2px;
            background: #ffffff;
            padding: 10px 28px;
            border-radius: 10px;
            border: 2.5px solid #e63946;
            box-shadow: 0 5px 15px rgba(230, 57, 70, 0.18);
        }
        .memo-body {
            padding: 30px 35px;
        }
        .memo-meta-row {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding-bottom: 16px;
            margin-bottom: 22px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14.5px;
        }
        .memo-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
        }
        .memo-table th, .memo-table td {
            padding: 12px 16px;
            border: 1px solid #cbd5e1;
            text-align: left;
            font-size: 14.5px;
        }
        .memo-table th {
            background: #f1f5f9;
            color: #123456;
            width: 38%;
            font-weight: 700;
        }
        .memo-table td {
            color: #0f172a;
            font-weight: 600;
        }
        .memo-actions {
            background: #f8fafc;
            padding: 20px 35px 28px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        .btn-memo {
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14.5px;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        @media print {
            body * { visibility: hidden; }
            #cargoMemo, #cargoMemo * { visibility: visible; }
            #cargoMemo { position: absolute; left: 0; top: 0; width: 100%; box-shadow: none; }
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

        <?php if (!empty($reference_no)): ?>
            <!-- Generated Shipment Memo -->
            <div class="memo-box" id="cargoMemo">
                <div class="memo-top">
                    <div class="memo-logo-wrap">
                        <img src="assets/images/logo.png" alt="GM Cargo & Logistics">
                    </div>
                    <div class="memo-company-info">
                        <strong>GM Cargo & Logistics</strong>
                        <span><i class="fas fa-phone-alt"></i> Phone / WhatsApp: +880 1720-481734</span><br>
                        <span><i class="fas fa-envelope"></i> Email: info@gmcargo.com</span><br>
                        <span><i class="fas fa-globe-asia"></i> China ↔ Bangladesh Freight & Sourcing</span>
                    </div>
                </div>

                <div class="memo-code-area">
                    <span>Shipment Tracking / Reference Code</span>
                    <div class="memo-big-code"><?php echo htmlspecialchars($reference_no); ?></div>
                </div>

                <div class="memo-body">
                    <div class="memo-meta-row">
                        <div>
                            <strong>Customer Name:</strong> <?php echo htmlspecialchars($user_name); ?><br>
                            <strong>Contact Number:</strong> <?php echo htmlspecialchars($_POST['phone_number'] ?? ''); ?>
                        </div>
                        <div style="text-align: right;">
                            <strong>Booking Date:</strong> <?php echo date('d M, Y h:i A'); ?><br>
                            <strong>Status:</strong> <span style="color: #d97706; font-weight: 700;">Pending / Processing</span>
                        </div>
                    </div>

                    <h3 style="color: #123456; margin-bottom: 14px; font-size: 17px;">
                        <i class="fas fa-file-invoice"></i> Complete Shipment Details
                    </h3>

                    <table class="memo-table">
                        <tbody>
                            <?php foreach ($submitted_data as $label => $val): ?>
                                <tr>
                                    <th><?php echo htmlspecialchars($label); ?></th>
                                    <td><?php echo nl2br(htmlspecialchars($val)); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <p style="font-size: 13px; color: #64748b; text-align: center;">
                        * Please keep this <strong>Tracking Code</strong> safe to check live updates on our Tracking page.
                    </p>
                </div>

                <div class="memo-actions no-print">
                    <button type="button" onclick="window.print()" class="btn-memo" style="background: #123456; color: #fff;">
                        <i class="fas fa-print"></i> Print / Save PDF Memo
                    </button>
                    <a href="tracking.php" class="btn-memo" style="background: #e63946; color: #fff;">
                        <i class="fas fa-search-location"></i> Track Shipment
                    </a>
                </div>
            </div>

        <?php else: ?>
            <!-- Cargo Booking Form -->
            <div class="form-wrapper">
                <h1 style="color: #fff; font-size: 28px; margin-bottom: 8px;">Book Your Cargo</h1>
                <p style="color: #cbd5e1; margin-bottom: 25px; font-size: 14.5px;">Select your preferred method and provide product details.</p>

                <?php if (!empty($error)): ?>
                    <div style="background: rgba(230, 57, 70, 0.2); border: 1px solid #e63946; color: #ffb3b8; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px;">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="logistics-booking.php">
                    <div class="form-group">
                        <label>Select Cargo Method *</label>
                        <div class="cargo-methods-grid">
                            <label class="cargo-card">
                                <input type="radio" name="cargo_method" value="Hand Carry (Fastest 1-2 days)" required checked>
                                <div class="card-content">
                                    <i class="fas fa-suitcase-rolling" style="color: #3498db;"></i>
                                    <strong>Hand Carry</strong>
                                    <p>Fastest (1-2 days)</p>
                                </div>
                            </label>

                            <label class="cargo-card">
                                <input type="radio" name="cargo_method" value="Time Lane (Regular 6-7 days)" required>
                                <div class="card-content">
                                    <i class="fas fa-truck-fast" style="color: #f1c40f;"></i>
                                    <strong>Time Lane</strong>
                                    <p>Regular (6-7 days)</p>
                                </div>
                            </label>

                            <label class="cargo-card">
                                <input type="radio" name="cargo_method" value="Air / Sea (Bulk 30-45 days)" required>
                                <div class="card-content">
                                    <i class="fas fa-ship" style="color: #2ecc71;"></i>
                                    <strong>Air / Sea</strong>
                                    <p>Bulk (30-45 days)</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="route">Route (Destination) *</label>
                        <select id="route" name="route" required>
                            <option value="">-- Select --</option>
                            <option value="China to Bangladesh">China to Bangladesh</option>
                            <option value="Bangladesh to China">Bangladesh to China</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="phone_number">Phone / WhatsApp Number *</label>
                        <input type="tel" id="phone_number" name="phone_number" placeholder="e.g. +880 17XX-XXXXXX" required>
                    </div>

                    <div class="form-group">
                        <label for="travel_date">Expected Travel / Shipping Date</label>
                        <input type="date" id="travel_date" name="travel_date">
                    </div>

                    <div class="form-group">
                        <label for="weight">Product Weight (KG)</label>
                        <input type="text" id="weight" name="weight" placeholder="e.g. 5.5">
                    </div>

                    <div class="form-group">
                        <label for="product_type">Product Type / Description *</label>
                        <input type="text" id="product_type" name="product_type" placeholder="e.g. Mobile Accessories, Clothing" required>
                    </div>

                    <div class="form-group">
                        <label for="notes">Notes (Optional)</label>
                        <textarea id="notes" name="notes" rows="3" placeholder="Any special instructions..."></textarea>
                    </div>

                    <button type="submit" class="btn-submit">
                        Confirm Booking & Generate Memo
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>