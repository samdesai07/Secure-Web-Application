<?php
require_once "../config/db.php";

if (!isset($_GET["token"])) {
    die("Invalid access.");
}

$token = $_GET["token"];

$stmt = $conn->prepare("SELECT id, token_expiry FROM users WHERE reset_token=?");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Invalid or expired token.");
}

$user = $result->fetch_assoc();

if (strtotime($user["token_expiry"]) < time()) {
    die("Token expired.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $new_password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $update = $conn->prepare("UPDATE users SET password=?, reset_token=NULL, token_expiry=NULL WHERE id=?");
    $update->bind_param("si", $new_password, $user["id"]);
    $update->execute();

    echo "Password reset successful. <a href='login.php'>Login</a>";
    exit();
}
?>

<link rel="stylesheet" href="../assets/style.css">

<div class="card">
    <h2>Reset Password</h2>

    <form method="POST">
        <input type="password" name="password" placeholder="New Password" required>
        <button type="submit">Reset Password</button>
    </form>
</div>
