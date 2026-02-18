<?php
session_start();
include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Invalid credentials";
    }
}
?>

<link rel="stylesheet" href="../assets/style.css">

<div class="card">
    <h2>Login</h2>

    <form method="POST">
        <input name="email" type="email" required placeholder="Email">
        <input name="password" type="password" required placeholder="Password">
        <button>Login<br></button>
        <p><br>
    <a href="forgot_password.php">Forgot Password?</a>
</p>

    </form>

    <p class="switch">
        Don’t have an account?
        <a href="register.php">Register</a>
    </p>
</div>
