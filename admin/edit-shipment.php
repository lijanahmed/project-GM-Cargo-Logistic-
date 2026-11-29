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

require_once "../classes/Database.php";

$db = new Database();
$conn = $db->connection;

$message = "";

if (!isset($_GET['id'])) {
    die("Shipment ID is missing!");
}

$id = intval($_GET['id']);


// Get shipment data
$sql = "SELECT * FROM shipments WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Shipment not found!");
}

$shipment = $result->fetch_assoc();

// Update shipment
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_name = trim($_POST['product_name']);
    $weight = floatval($_POST['weight']);
    $shipping_method = $_POST['shipping_method'];
    $status = $_POST['status'];

    $sql = "UPDATE shipments
            SET product_name = ?,
                weight = ?,
                shipping_method = ?,
                status = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sdssi",
        $product_name,
        $weight,
        $shipping_method,
        $status,
        $id
    );

    if ($stmt->execute()) {
        $message = "Shipment updated successfully!";

        // Refresh shipment data
        $stmt = $conn->prepare("SELECT * FROM shipments WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $shipment = $result->fetch_assoc();

    } else {
        $message = "Error updating shipment!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Shipment</title>
</head>
<body>

    <h1>Edit Shipment</h1>

    <p>
        <?php echo htmlspecialchars($message); ?>
    </p>

    <form method="POST">

        <label>Product Name:</label>
        <input
            type="text"
            name="product_name"
            value="<?php echo htmlspecialchars($shipment['product_name']); ?>"
            required
        >

        <br><br>

        <label>Weight (KG):</label>
        <input
            type="number"
            name="weight"
            step="0.01"
            value="<?php echo htmlspecialchars($shipment['weight']); ?>"
            required
        >

        <br><br>

        <label>Shipping Method:</label>
        <select name="shipping_method" required>
            <option value="air" <?php if ($shipment['shipping_method'] == 'air') echo 'selected'; ?>>
                Air Cargo
            </option>

            <option value="sea" <?php if ($shipment['shipping_method'] == 'sea') echo 'selected'; ?>>
                Sea Cargo
            </option>

            <option value="express" <?php if ($shipment['shipping_method'] == 'express') echo 'selected'; ?>>
                Express
            </option>
        </select>

        <br><br>

        <label>Status:</label>
        <select name="status" required>
            <option value="Pending" <?php if ($shipment['status'] == 'Pending') echo 'selected'; ?>>
                Pending
            </option>

            <option value="Processing" <?php if ($shipment['status'] == 'Processing') echo 'selected'; ?>>
                Processing
            </option>

            <option value="Shipped" <?php if ($shipment['status'] == 'Shipped') echo 'selected'; ?>>
                Shipped
            </option>

            <option value="Delivered" <?php if ($shipment['status'] == 'Delivered') echo 'selected'; ?>>
                Delivered
            </option>
        </select>

        <br><br>

        <button type="submit">Update Shipment</button>

    </form>

    <br>

    <a href="shipments.php">Back to Shipments</a>

</body>
</html>
