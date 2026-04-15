<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.html");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page">
    <h2>Welcome, <?php echo $_SESSION['email']; ?></h2>

    <div class="dashboard-info">
        <p class="message">You are now logged in. Use the logout button below to sign out when you are done.</p>
    </div>

    <a class="logout-link" href="logout.php">Logout</a>
</div>

</body>
</html>