<?php
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 0);

$trackingId = trim($_GET['tracking_id'] ?? '');

if ($trackingId === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Please enter a valid Tracking ID.'
    ]);
    exit;
}

$host = 'localhost';
$db_name = 'gm_cargo';
$username = 'root';
$password = '';

if (file_exists(__DIR__ . '/../.env')) {
    $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0 || strpos($line, '=') === false) continue;
        list($k, $v) = explode('=', $line, 2);
        $k = trim($k);
        $v = trim($v, " \t\n\r\0\x0B\"'");
        if ($k === 'DB_HOST') $host = $v;
        if ($k === 'DB_NAME') $db_name = $v;
        if ($k === 'DB_USER') $username = $v;
        if ($k === 'DB_PASS') $password = $v;
    }
}

$conn = new mysqli($host, $username, $password, $db_name);

if ($conn->connect_error) {
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . $conn->connect_error
    ]);
    exit;
}

// ১. প্রথমে shipments টেবিলে খুঁজবে
$stmt = $conn->prepare("SELECT tracking_id, product_name, weight, shipping_method, status, created_at FROM shipments WHERE tracking_id = ? LIMIT 1");
if ($stmt) {
    $stmt->bind_param("s", $trackingId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        echo json_encode([
            'success' => true,
            'data' => [
                'tracking_id'     => $row['tracking_id'],
                'product_name'    => $row['product_name'] ?? 'Cargo Shipment',
                'weight'          => $row['weight'] ?? '0',
                'shipping_method' => $row['shipping_method'] ?? 'Standard',
                'status'          => ucfirst($row['status'] ?? 'In Transit'),
                'created_at'      => $row['created_at'] ?? ''
            ]
        ]);
        $stmt->close();
        $conn->close();
        exit;
    }
    $stmt->close();
}

// ২. shipments টেবিলে না পেলে service_requests টেবিলের reference_no কলামে খুঁজবে
$stmt2 = $conn->prepare("SELECT reference_no, service_type, form_data, status, created_at FROM service_requests WHERE reference_no = ? LIMIT 1");
if ($stmt2) {
    $stmt2->bind_param("s", $trackingId);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    if ($req = $result2->fetch_assoc()) {
        // form_data JSON থেকে পণ্যের নাম, ওজন ও কার্গো টাইপ বের করা
        $formData = json_decode($req['form_data'] ?? '{}', true);
        if (!is_array($formData)) {
            $formData = [];
        }

        $productName = $formData['product_name'] 
            ?? $formData['item_name'] 
            ?? $formData['description'] 
            ?? ucwords(str_replace('_', ' ', $req['service_type'] ?? 'Logistics Booking'));

        $weight = $formData['weight'] ?? $formData['total_weight'] ?? 'Pending';
        $method = $formData['cargo_type'] ?? $formData['shipping_method'] ?? $req['service_type'] ?? 'Standard';

        echo json_encode([
            'success' => true,
            'data' => [
                'tracking_id'     => $req['reference_no'],
                'product_name'    => $productName,
                'weight'          => $weight,
                'shipping_method' => ucwords(str_replace('_', ' ', $method)),
                'status'          => ucfirst($req['status'] ?? 'Pending'),
                'created_at'      => $req['created_at'] ?? ''
            ]
        ]);
        $stmt2->close();
        $conn->close();
        exit;
    }
    $stmt2->close();
}

echo json_encode([
    'success' => false,
    'message' => 'No shipment or booking found with Tracking ID: ' . $trackingId
]);

$conn->close();