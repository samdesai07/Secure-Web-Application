<?php
include "../includes/session.php";

if ($_SESSION['role'] !== 'admin') {
    die("Access Denied");
}
?>

<h2>Admin Panel</h2>
<p>Only admin can see this page.</p>
<a href="dashboard.php">Back</a>
