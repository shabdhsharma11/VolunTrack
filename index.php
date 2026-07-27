<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'includes/db.php';

// Fetch quick statistics from DB
$totalVolunteers = 0;
$result = $conn->query("SELECT COUNT(*) AS count FROM users WHERE role = 'volunteer'");
if ($result) {
    $row = $result->fetch_assoc();
    $totalVolunteers = $row['count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VolunTrack - Volunteer Management Portal</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/nav.php'; ?>

    <!-- Hero Section -->
    <header class="hero-section">
        <div class="hero-content">
            <h1>Empowering Communities Through Action</h1>
            <p>Connect with meaningful non-profit initiatives, track your volunteer impact, and coordinate community events efficiently.</p>
            <div class="hero-buttons">
                <a href="register.php" class="btn-hero primary">Become a Volunteer</a>
                <a href="login.php" class="btn-hero secondary">Access Portal</a>
            </div>
        </div>
    </header>

    <!-- Platform Stats & Features -->
    <section class="features-section">
        <div class="container">
            <h2 class="section-title">Why Choose VolunTrack?</h2>
            
            <div class="stats-card">
                <h3><?php echo $totalVolunteers; ?>+</h3>
                <p>Registered Community Volunteers</p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="icon">📋</div>
                    <h3>Task Management</h3>
                    <p>Easily sign up for upcoming community drives, charity events, and local workshops.</p>
                </div>
                <div class="feature-card">
                    <div class="icon">📊</div>
                    <h3>Impact Tracking</h3>
                    <p>Keep a real-time log of your contributed volunteer hours and recognized service certificates.</p>
                </div>
                <div class="feature-card">
                    <div class="icon">🛡️</div>
                    <h3>Admin Oversight</h3>
                    <p>Comprehensive administrative tools for organizing teams, approving requests, and generating reports.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="site-footer">
        <p>&copy; <?php echo date("Y"); ?> VolunTrack Management System. Built for Internship Project.</p>
    </footer>
</body>
</html>