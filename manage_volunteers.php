<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'includes/db.php';

// Guard: Only logged-in Admins can access this page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";

// Handle Role Updates (Promote / Demote)
if (isset($_GET['action']) && $_GET['action'] === 'toggle_role' && isset($_GET['id'])) {
    $target_id = intval($_GET['id']);
    $new_role = ($_GET['current'] === 'admin') ? 'volunteer' : 'admin';
    
    $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
    $stmt->bind_param("si", $new_role, $target_id);
    if ($stmt->execute()) {
        $message = "User role successfully updated to " . ucfirst($new_role) . ".";
    }
    $stmt->close();
}

// Handle User Deletion
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $target_id = intval($_GET['id']);
    // Prevent deleting your own logged-in admin account
    if ($target_id !== $_SESSION['user_id']) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $target_id);
        if ($stmt->execute()) {
            $message = "Volunteer deleted successfully.";
        }
        $stmt->close();
    } else {
        $message = "Error: You cannot delete your own active admin account.";
    }
}

// Search functionality
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if ($search !== '') {
    $stmt = $conn->prepare("SELECT id, name, email, role, created_at FROM users WHERE name LIKE ? OR email LIKE ? ORDER BY id DESC");
    $searchTerm = "%" . $search . "%";
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $volunteers = $stmt->get_result();
} else {
    $volunteers = $conn->query("SELECT id, name, email, role, created_at FROM users ORDER BY id DESC");
}
?>
<?php
session_start();

// If the user is NOT logged in, or their role is NOT 'admin', kick them out!
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // Redirect them back to the standard dashboard or homepage
    header("Location: dashboard.php"); 
    exit(); // Stop the rest of the page from loading
}

// ... the rest of your admin page code continues here ...
?>
<?php
session_start();

// Check if the user is logged in AND has the 'admin' role
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!-- The rest of your admin dashboard HTML starts down here -->
<!DOCTYPE html>
<html lang="en">
...
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Volunteers - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
    <?php include 'includes/nav.php'; ?>

    <div class="admin-container">
        <header class="page-header">
            <div>
                <h2>Volunteer Management Dashboard</h2>
                <p>View, manage roles, and monitor registered platform users.</p>
            </div>
            <a href="register.php" class="btn-primary">+ Add New Volunteer</a>
        </header>

        <?php if($message): ?>
            <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <!-- Search Bar -->
        <div class="table-actions">
            <form method="GET" action="" class="search-form">
                <input type="text" name="search" placeholder="Search by name or email..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Search</button>
                <?php if($search !== ''): ?>
                    <a href="manage_volunteers.php" class="btn-reset">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Volunteers Data Table -->
        <div class="table-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($volunteers && $volunteers->num_rows > 0): ?>
                        <?php while ($row = $volunteers->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $row['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td>
                                    <span class="badge <?php echo $row['role'] === 'admin' ? 'badge-admin' : 'badge-volunteer'; ?>">
                                        <?php echo ucfirst($row['role']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                <td class="action-buttons">
                                    <a href="manage_volunteers.php?action=toggle_role&id=<?php echo $row['id']; ?>&current=<?php echo $row['role']; ?>" 
                                       class="btn-sm btn-secondary" 
                                       onclick="return confirm('Change role for this user?')">
                                        Toggle Role
                                    </a>
                                    <a href="assign_task.php?id=<?php echo $row['id']; ?>" class="btn-sm" style="background-color: #3b82f6; color: white; padding: 4px 8px; border-radius: 4px; text-decoration: none; font-size: 0.85rem; margin-right: 5px;">Assign Task</a>
                                    <?php if ($row['id'] !== $_SESSION['user_id']): ?>
                                        <a href="manage_volunteers.php?action=delete&id=<?php echo $row['id']; ?>" 
                                           class="btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this volunteer?')">
                                            Delete
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">(You)</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No volunteers found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>