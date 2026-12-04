<?php
require_once 'header.php';
require_once 'config/constants.php';
require_once 'classes/Database.php';

$db = new Database();
$conn = $db->connection;

$message = "";
$memo_data = null;

// Form Submit Handle
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_cargo'])) {
    $route = $_POST['route'];
    $cargo_type = $_POST['cargo_type']; // handcarry, timelane, air, sea
    $travel_date = $_POST['travel_date'];
    $weight = $_POST['weight'];
    $product_type = $_POST['product_type'];
    $notes = trim($_POST['notes']);

    $user_id = $_SESSION['user_id'];
    $service_type = 'logistics_booking';
    
    // Reference Number
    $year = date('Y');
    $stmt = $conn->query("SELECT COUNT(id) as total FROM service_requests");
    $next_id = $stmt->fetch_assoc()['total'] + 1;
    $reference_no = "GMC-CRG-" . $year . "-" . str_pad($next_id, 4, '0', STR_PAD_LEFT);

    $form_data = json_encode([
        'route' => $route,
        'cargo_type' => $cargo_type,
        'travel_date' => $travel_date,
        'weight' => $weight,
        'product_type' => $product_type,
        'notes' => $notes
    ], JSON_UNESCAPED_UNICODE);

    $status = 'pending';
    
    $insert = $conn->prepare("INSERT INTO service_requests (user_id, service_type, reference_no, form_data, status) VALUES (?, ?, ?, ?, ?)");
    $insert->bind_param("issss", $user_id, $service_type, $reference_no, $form_data, $status);
    
    if ($insert->execute()) {
        $memo_data = [
            'ref' => $reference_no,
            'route' => $route,
            'cargo' => $cargo_type,
            'date' => $travel_date,
            'weight' => $weight,
            'type' => $product_type,
            'notes' => $notes
        ];
    } else {
        $message = "Booking failed. Please try again.";
    }
}
?>

<!-- Include html2pdf Library for PDF Download -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<div class="dash-container">
    <?php if ($memo_data): ?>
        <!-- This wrapper will be converted to PDF -->
        <div id="memo-wrapper" style="background: #fff; color: #333; padding: 40px; border-radius: 12px; max-width: 650px; margin: 0 auto; box-shadow: 0 10px 30px rgba(0,0,0,0.5); position: relative; overflow: hidden; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
            
            <!-- Memo Header -->
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #e63946; padding-bottom: 20px; margin-bottom: 30px;">
                <div>
                    <h1 style="color: #123456; margin: 0; font-size: 24px;">GM Cargo & Logistics</h1>
                    <p style="margin: 5px 0 0; color: #666; font-size: 14px;">Delivering Trust across borders!</p>
                </div>
                <div style="text-align: right;">
                    <h2 style="color: #e63946; margin: 0; font-size: 20px;">BOOKING MEMO</h2>
                    <p style="margin: 5px 0 0; color: #666; font-size: 13px;">Date: <?php echo date('d M Y'); ?></p>
                </div>
            </div>

            <!-- Customer Info (Static for now, can be dynamic) -->
            <div style="margin-bottom: 30px;">
                <p style="margin: 0; font-size: 14px; color: #555;">Billed To:</p>
                <h3 style="margin: 5px 0 0; color: #123456;"><?php echo htmlspecialchars($_SESSION['user_name']); ?></h3>
                <p style="margin: 2px 0 0; font-size: 13px; color: #777;">Customer ID: #<?php echo $_SESSION['user_id']; ?></p>
            </div>

            <!-- Table of details -->
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
                <tr style="background: #f8f9fa; border-bottom: 2px solid #ddd;">
                    <th style="padding: 12px; text-align: left; color: #123456; font-size: 14px;">Description</th>
                    <th style="padding: 12px; text-align: right; color: #123456; font-size: 14px;">Details</th>
                </tr>
                <tr>
                    <td style="padding: 12px; border-bottom: 1px solid #eee; font-size: 14px;"><strong>Reference No:</strong></td>
                    <td style="padding: 12px; text-align: right; border-bottom: 1px solid #eee; color: #e63946; font-weight: bold; font-size: 14px;"><?php echo $memo_data['ref']; ?></td>
                </tr>
                <tr>
                    <td style="padding: 12px; border-bottom: 1px solid #eee; font-size: 14px;"><strong>Route:</strong></td>
                    <td style="padding: 12px; text-align: right; border-bottom: 1px solid #eee; font-size: 14px;"><?php echo strtoupper(str_replace('_', ' ', $memo_data['route'])); ?></td>
                </tr>
                <tr>
                    <td style="padding: 12px; border-bottom: 1px solid #eee; font-size: 14px;"><strong>Cargo Method:</strong></td>
                    <td style="padding: 12px; text-align: right; border-bottom: 1px solid #eee; font-size: 14px;"><?php echo ucfirst($memo_data['cargo']); ?></td>
                </tr>
                <tr>
                    <td style="padding: 12px; border-bottom: 1px solid #eee; font-size: 14px;"><strong>Expected Date:</strong></td>
                    <td style="padding: 12px; text-align: right; border-bottom: 1px solid #eee; font-size: 14px;"><?php echo date('d M Y', strtotime($memo_data['date'])); ?></td>
                </tr>
                <tr>
                    <td style="padding: 12px; border-bottom: 1px solid #eee; font-size: 14px;"><strong>Product Weight:</strong></td>
                    <td style="padding: 12px; text-align: right; border-bottom: 1px solid #eee; font-size: 14px;"><?php echo $memo_data['weight']; ?> KG</td>
                </tr>
                <tr>
                    <td style="padding: 12px; border-bottom: 1px solid #eee; font-size: 14px;"><strong>Product Type:</strong></td>
                    <td style="padding: 12px; text-align: right; border-bottom: 1px solid #eee; font-size: 14px;"><?php echo htmlspecialchars($memo_data['type']); ?></td>
                </tr>
            </table>

            <?php if ($memo_data['notes']): ?>
                <div style="margin-bottom: 30px;">
                    <p style="margin: 0; font-size: 14px; color: #555;"><strong>Notes:</strong></p>
                    <p style="margin: 5px 0 0; font-size: 13px; color: #777; background: #f9f9f9; padding: 10px; border-radius: 5px;"><?php echo nl2br(htmlspecialchars($memo_data['notes'])); ?></p>
                </div>
            <?php endif; ?>

            <div style="text-align: center; border-top: 2px dashed #ccc; padding-top: 20px;">
                <p style="color: #e63946; font-weight: bold; font-size: 15px; margin-bottom: 5px;">Thank you for choosing GM Cargo!</p>
                <p style="color: #888; font-size: 12px; margin-top: 0;">If you have any questions, contact us at +8801720481734</p>
            </div>
        </div>

        <!-- Buttons (These will NOT be in the PDF) -->
        <div style="text-align: center; margin-top: 30px;" id="action-buttons">
            <button onclick="downloadPDF()" style="background: #e63946; color: #fff; border: none; padding: 12px 25px; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: bold; margin-right: 10px; transition: 0.3s;">
                <i class="fas fa-file-pdf"></i> Download PDF
            </button>
            <button onclick="window.print()" style="background: #3498db; color: #fff; border: none; padding: 12px 25px; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: bold; margin-right: 10px; transition: 0.3s;">
                <i class="fas fa-print"></i> Print
            </button>
            <a href="dashboard.php" style="display: inline-block; background: #123456; color: #fff; text-decoration: none; padding: 12px 25px; border-radius: 6px; font-size: 16px; font-weight: bold;">
                Go to Dashboard
            </a>
        </div>

        <!-- PDF Generation Script -->
        <script>
            function downloadPDF() {
                // Hide buttons before PDF generation (so they don't appear in PDF)
                document.getElementById('action-buttons').style.display = 'none';
                
                const element = document.getElementById('memo-wrapper');
                const opt = {
                    margin:       0.5,
                    filename:     '<?php echo $memo_data['ref']; ?>.pdf',
                    image:        { type: 'jpeg', quality: 0.98 },
                    html2canvas:  { scale: 2 },
                    jsPDF:        { unit: 'in', format: 'letter', orientation: 'portrait' }
                };

                // Generate PDF
                html2pdf().set(opt).from(element).save().then(() => {
                    // Show buttons again after PDF is downloaded
                    document.getElementById('action-buttons').style.display = 'block';
                });
            }
        </script>

    <?php else: ?>
        <!-- BOOKING FORM -->
        <div class="form-wrapper" style="max-width: 800px; margin: 0 auto;">
            <h1 class="page-title" style="margin-bottom: 10px;">Book Your Cargo</h1>
            <p style="color: #ccc; margin-bottom: 30px;">Select your preferred method and provide product details.</p>

            <?php if ($message): ?>
                <div style="background: rgba(230, 57, 70, 0.2); color: #e63946; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #e63946;">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <input type="hidden" name="book_cargo" value="1">
                
                <!-- Cargo Options (3 Types) -->
                <label style="color: #f1c40f; font-weight: bold; margin-bottom: 10px; display: block;">Select Cargo Method</label>
                <div class="cargo-options" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 25px;">
                    
                    <label class="cargo-card">
                        <input type="radio" name="cargo_type" value="handcarry" required>
                        <div class="card-content">
                            <i class="fas fa-suitcase" style="font-size: 30px; color: #3498db; margin-bottom: 10px;"></i>
                            <strong>Hand Carry</strong>
                            <p style="font-size: 12px; margin-top: 5px;">Fastest (1-2 days)</p>
                        </div>
                    </label>

                    <label class="cargo-card">
                        <input type="radio" name="cargo_type" value="timelane">
                        <div class="card-content">
                            <i class="fas fa-truck-fast" style="font-size: 30px; color: #f1c40f; margin-bottom: 10px;"></i>
                            <strong>Time Lane</strong>
                            <p style="font-size: 12px; margin-top: 5px;">Regular (6-7 days)</p>
                        </div>
                    </label>

                    <label class="cargo-card">
                        <input type="radio" name="cargo_type" value="cargo">
                        <div class="card-content">
                            <i class="fas fa-ship" style="font-size: 30px; color: #2ecc71; margin-bottom: 10px;"></i>
                            <strong>Air / Sea</strong>
                            <p style="font-size: 12px; margin-top: 5px;">Bulk (30-45 days)</p>
                        </div>
                    </label>

                </div>

                <div class="form-group">
                    <label>Route (Destination)</label>
                    <select name="route" required>
                        <option value="">-- Select --</option>
                        <option value="china_to_bd">🇨🇳 China to 🇧🇩 Bangladesh</option>
                        <option value="bd_to_china">🇧🇩 Bangladesh to 🇨🇳 China</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Expected Travel Date</label>
                    <input type="date" name="travel_date" required>
                </div>

                <div class="form-group">
                    <label>Product Weight (KG)</label>
                    <input type="number" step="0.1" name="weight" placeholder="e.g. 5.5" required>
                </div>

                <div class="form-group">
                    <label>Product Type / Description</label>
                    <input type="text" name="product_type" placeholder="e.g. Mobile Accessories, Clothes" required>
                </div>

                <div class="form-group">
                    <label>Notes (Optional)</label>
                    <textarea name="notes" rows="3" placeholder="Any special instructions..."></textarea>
                </div>

                <button type="submit" class="btn-submit">Confirm Booking & Generate Memo</button>
            </form>
        </div>
    <?php endif; ?>
</div>

</body>
</html>