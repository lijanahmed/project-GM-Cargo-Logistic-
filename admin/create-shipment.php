<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['user_role'] != 'admin') {
    echo "Access Denied! Admin Only.";
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    require_once "../classes/Database.php";

$db = new Database();
$conn = $db->connection;

// Check customer ID

$check = $conn->prepare(
    "SELECT id FROM users WHERE id = ? AND role = 'customer'"
);

$check->bind_param("i", $user_id);
$check->execute();

$result = $check->get_result();

if ($result->num_rows == 0) {

    $message = "Invalid Customer ID!";

} 

    else {

    $sql = "INSERT INTO shipments
            (user_id, tracking_id, product_name, weight, shipping_method, status)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "issdss",
        $user_id,
        $tracking_id,
        $product_name,
        $weight,
        $shipping_method,
        $status
    );

    if ($stmt->execute()) {

        $message = "Shipment created successfully!";

    } else {

        $message = "Error creating shipment: " . $stmt->error;

    

}

}

    $user_id = intval($_POST['user_id']);
    $tracking_id = trim($_POST['tracking_id']);
    $product_name = trim($_POST['product_name']);
    $weight = floatval($_POST['weight']);
    $shipping_method = $_POST['shipping_method'];
    $status = $_POST['status'];

    require_once "../classes/Database.php";

    $db = new Database();
    $conn = $db->connection;

    $sql = "INSERT INTO shipments
            (user_id, tracking_id, product_name, weight, shipping_method, status)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "issdss",
        $user_id,
        $tracking_id,
        $product_name,
        $weight,
        $shipping_method,
        $status
    );

    if ($stmt->execute()) {
        $message = "Shipment created successfully!";
    } else {
        $message = "Error creating shipment.";
    }
}?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Shipment - GM Cargo</title>
</head>
<body>

    <h1>Create New Shipment</h1>
    <p>
    <?php echo htmlspecialchars($message); ?>
</p>

    <form method="POST" action="">

        <label>Customer ID:</label>
        <input type="number" name="user_id" required>

        <br><br>

        <label>Tracking ID:</label>
        <input type="text" name="tracking_id" required>

        <br><br>

        <label>Product Name:</label>
        <input type="text" name="product_name" required>

        <br><br>

        <label>Weight (KG):</label>
        <input type="number" step="0.01" name="weight" required>

        <br><br>

        <label>Shipping Method:</label>

        <select name="shipping_method" required>
            <option value="">Select Method</option>
            <option value="air">Air Cargo</option>
            <option value="sea">Sea Cargo</option>
            <option value="express">Express</option>
        </select>

        <br><br>

        <label>Status:</label>

        <select name="status" required>
            <option value="Pending">Pending</option>
            <option value="Processing">Processing</option>
            <option value="Shipped">Shipped</option>
            <option value="Delivered">Delivered</option>
        </select>

        <br><br>

        <button type="submit">Create Shipment</button>

    </form>

</body>
</html>