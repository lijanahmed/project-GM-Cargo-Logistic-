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

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>

    <h1>Admin Dashboard</h1>

    <h3>
        Welcome,
        <?php echo htmlspecialchars($_SESSION['user_name']); ?>
    </h3>

    <p>You have Admin Access.</p>

    <a href="../index.php">Back to Home</a>

    <br><br>

    <a href="../logout.php">Logout</a>

</body>
</html>