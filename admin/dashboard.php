<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
}
?>

<h1>Admin Dashboard</h1>
<p>Welcome Admin 👑</p>
<a href="../logout.php">Logout</a>
