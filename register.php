<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'includes/db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);
        
        if ($stmt->execute()) {
            header("Location: login.php?success=1");
            exit();
        }
        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        // Error code 1062 represents a duplicate entry violation in MySQL
        if ($e->getCode() === 1062) {
            $error = "This email is already registered. Please <a href='login.php' class='alert-link'>login here</a> or use a different email.";
        } else {
            $error = "An error occurred during registration. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - VolunTrack</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include 'includes/nav.php'; ?>

    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-header">
                <h2>Join VolunTrack</h2>
                <p class="auth-subtitle">Create an account to start volunteering</p>
            </div>
            
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form id="registerForm" method="POST" action="">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" placeholder="John Doe" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="name@example.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" id="password" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn-block">Create Account</button>
            </form>
            <div class="auth-footer">
                Already have an account? <a href="login.php">Sign In</a>
            </div>
        </div>
    </div>
    <script src="assets/js/script.js"></script>
</body>
</html>