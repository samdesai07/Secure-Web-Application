<?php
require_once "../config/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } else {

        $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {

            $token = bin2hex(random_bytes(32));
            $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

            $update = $conn->prepare("UPDATE users SET reset_token=?, token_expiry=? WHERE email=?");
            $update->bind_param("sss", $token, $expiry, $email);
            $update->execute();

            $reset_link = "http://localhost/secure-web-app/public/reset_password.php?token=$token";

            $message = "Reset link (for demo): <br><a href='$reset_link'>$reset_link</a>";
        } else {
            $message = "Email not found.";
        }
    }
}
?>

<link rel="stylesheet" href="../assets/style.css">

<div class="card">
    <h2>Forgot Password</h2>

    <form method="POST">
        <input type="email" name="email" placeholder="Enter your email" required>
        <button type="submit">Send Reset Link</button>
    </form>

    <p style="color:red;"><?php echo $message; ?></p>
</div>
