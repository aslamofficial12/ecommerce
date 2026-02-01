<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
}
?>

<h1>Customer Dashboard</h1>
<p>Welcome Customer 🛒</p>
<a href="../logout.php">Logout</a>
