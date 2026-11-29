<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once "../classes/Database.php";

$db = new Database();
$conn = $db->connection;

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM shipments 
        WHERE user_id = ? 
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $user_id);

$stmt->execute();

$shipments = $stmt->get_result();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Dashboard - GM Cargo</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <header>
        <h2>GM Cargo & Logistics</h2>

        <nav>
            <a href="../index.php">Home</a>
            <a href="../tracking.php">Tracking</a>
            <a href="../logout.php">Logout</a>
        </nav>
    </header>

    <main class="dashboard">

        <h1>Customer Dashboard</h1>

        <h3>
            Welcome,
            <?php echo htmlspecialchars($_SESSION['user_name']); ?>
        </h3>

        <div class="dashboard-cards">

            <!-- My Shipments -->

            <div class="card">

                <h3>My Shipments</h3>

                <?php if ($shipments->num_rows > 0): ?>

                    <table border="1" cellpadding="10">

                        <tr>
                            <th>Tracking ID</th>
                            <th>Product</th>
                            <th>Method</th>
                            <th>Status</th>
                        </tr>

                        <?php while ($row = $shipments->fetch_assoc()): ?>

                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($row['tracking_id']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['product_name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['shipping_method']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['status']); ?>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    </table>

                <?php else: ?>

                    <p>You have no shipments yet.</p>

                <?php endif; ?>

            </div>


            <!-- Track Cargo -->

            <div class="card">

                <h3>Track Cargo</h3>

                <p>Check your shipment status.</p>

                <a href="../tracking.php">Track Now</a>

            </div>


            <!-- Contact Us -->

            <div class="card">

                <h3>Contact Us</h3>

                <p>Need help with your shipment?</p>

                <a href="../contact.php">Contact</a>

            </div>

        </div>

    </main>

</body>
</html>