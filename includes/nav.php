<?php
// Ensure a session is active so we can check if the user is logged in
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<style>
    /* Navbar Container */
    .navbar {
        background-color: #ffffff;
        padding: 25px 40px; 
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Left Side: Logo and Brand Name */
    .nav-brand {
        display: flex;
        align-items: center;
        text-decoration: none;
        color: #2b2b85;
        font-weight: 800;
        font-size: 1.4rem;
        transition: opacity 0.3s;
    }
    .nav-brand:hover {
        opacity: 0.8;
    }
    .nav-brand span {
        margin-left: 8px;
    }

    /* Right Side: Links */
    .nav-links {
        display: flex;
        align-items: center;
        gap: 30px;
    }
    .nav-links a {
        text-decoration: none;
        color: #555;
        font-weight: 500;
        transition: color 0.3s;
    }
    .nav-links a:hover {
        color: #2b2b85;
    }

    /* Action Buttons */
    .nav-links .logout-btn {
        background-color: #ffe4e6;
        color: #e11d48;
        padding: 10px 24px;
        border-radius: 6px;
        font-weight: bold;
        transition: background-color 0.3s;
    }
    .nav-links .logout-btn:hover {
        background-color: #fecdd3;
    }

    .nav-links .login-btn {
        background-color: #2b2b85;
        color: white;
        padding: 10px 24px;
        border-radius: 6px;
        font-weight: bold;
        transition: opacity 0.3s;
    }
    .nav-links .login-btn:hover {
        opacity: 0.9;
    }
</style>

<nav class="navbar">
    <a href="index.php" class="nav-brand">
        🤝 <span>VolunTrack</span>
    </a>
    
    <div class="nav-links">
        <a href="index.php">Home</a>

        <?php if (isset($_SESSION['role'])): ?>
            <!-- LINKS SHOWN WHEN LOGGED IN -->
            <a href="dashboard.php">My Dashboard</a>
            
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="manage_volunteers.php" style="color: #2b2b85; font-weight: bold;">Admin Portal</a>
            <?php endif; ?>

            <a href="logout.php" class="logout-btn">Logout</a>

        <?php else: ?>
            <!-- LINKS SHOWN WHEN LOGGED OUT -->
            <a href="login.php">Login</a>
            <a href="register.php" class="login-btn">Register</a>
        <?php endif; ?>
    </div>
</nav>