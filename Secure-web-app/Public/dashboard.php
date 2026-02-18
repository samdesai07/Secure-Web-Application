<?php
include "../includes/session.php";
?>

<link rel="stylesheet" href="../assets/style.css">

<div class="dashboard">

    <h2>User Dashboard</h2>

    <p class="welcome-text">
        Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> 👋
    </p>

    <div class="dashboard-actions">

        <?php if ($_SESSION['role'] === 'admin') { ?>
            <a href="admin.php" class="btn">Go to Admin Panel</a>
        <?php } ?>

        <a href="logout.php" class="btn logout-btn">Logout</a>

    </div>

</div>
