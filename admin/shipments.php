
<?php
session_start();

// Login check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Admin role check
if ($_SESSION['user_role'] != 'admin') {
    echo "Access Denied! Admin Only.";
    exit();
}

// Database connection
require_once "../classes/Database.php";

$db = new Database();
$conn = $db->connection;

$message = "";

// Delete shipment
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {

    $delete_id = intval($_POST['delete_id']);

    $sql = "DELETE FROM shipments WHERE id = ?";
    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $delete_id);

    if ($stmt->execute()) {
        header("Location: shipments.php");
        exit();
    } else {
        $message = "Error deleting shipment!";
    }
}

// Get all shipments
$sql = "SELECT shipments.*, users.name AS customer_name
        FROM shipments
        JOIN users ON shipments.user_id = users.id
        ORDER BY shipments.created_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Shipments</title>
</head>

<body>

    <h1>Manage Shipments</h1>

    <a href="dashboard.php">Admin Dashboard</a>
    |
    <a href="create-shipment.php">Create Shipment</a>

    <br><br>

    <p>
        <?php echo htmlspecialchars($message); ?>
    </p>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Tracking ID</th>
            <th>Customer</th>
            <th>Product</th>
            <th>Weight</th>
            <th>Shipping Method</th>
            <th>Status</th>
            <th>Action</th>
            <th>Delete</th>
        </tr>

        <?php while ($shipment = $result->fetch_assoc()): ?>

            <tr>

                <td>
                    <?php echo $shipment['id']; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($shipment['tracking_id']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($shipment['customer_name']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($shipment['product_name']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($shipment['weight']); ?> KG
                </td>

                <td>
                    <?php echo htmlspecialchars($shipment['shipping_method']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($shipment['status']); ?>
                </td>

                <td>
                    <a href="edit-shipment.php?id=<?php echo $shipment['id']; ?>">
                        Edit
                    </a>
                </td>

                <td>
                    <form method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this shipment?');">

                        <input
                            type="hidden"
                            name="delete_id"
                            value="<?php echo $shipment['id']; ?>"
                        >

                        <button type="submit">Delete</button>

                    </form>
                </td>

            </tr>

        <?php endwhile; ?>

    </table>

</body>

</html>
