<?php
require_once "../config/db.php";
require_once "../includes/validate.php";

$errors = [];
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = clean($_POST['username'] ?? '');
    $email    = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Basic validation
    if (empty($username) || empty($email) || empty($password)) {
        $errors[] = "All fields are required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters.";
    }

    // Check duplicate email
    if (empty($errors)) {
        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $errors[] = "Email already registered.";
        }
    }

    // Insert user
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO users (username, email, password) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $username, $email, $hashedPassword);

        if ($stmt->execute()) {
            $success = true;
        } else {
            $errors[] = "Something went wrong. Try again.";
        }
    }
}
?>

<link rel="stylesheet" href="../assets/style.css">

<div class="card">

    <h2>Create Account</h2>

    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <?php foreach ($errors as $error): ?>
                <p><?php echo $error; ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success-box">
            <p>Registered successfully!</p>
            <a href="login.php" class="btn">Login Now</a>
        </div>
    <?php else: ?>

    <form method="POST" autocomplete="off">
        <input 
            type="text" 
            name="username" 
            placeholder="Username" 
            required
        >

        <input 
            type="email" 
            name="email" 
            placeholder="Email Address" 
            required
        >

        <input 
            type="password" 
            name="password" 
            placeholder="Password (min 8 characters)" 
            minlength="8"
            required
        >

        <button type="submit">Create Account</button>
    </form>

    <p class="switch">
        Already have an account?
        <a href="login.php">Login</a>
    </p>

    <?php endif; ?>

</div>

