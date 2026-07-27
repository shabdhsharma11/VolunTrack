<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'includes/db.php';

// Security check: Ensure only admins can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$volunteer_id = $_GET['id'] ?? null;
if (!$volunteer_id) {
    header("Location: manage_volunteers.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_name = $_POST['task_name'];
    $task_date = $_POST['task_date'];
    $task_time = $_POST['task_time'];
    $task_description = $_POST['task_description'];

    $stmt = $conn->prepare("INSERT INTO tasks (volunteer_id, task_name, task_date, task_time, task_description) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $volunteer_id, $task_name, $task_date, $task_time, $task_description);
    
    if ($stmt->execute()) {
        header("Location: manage_volunteers.php?success=task_assigned");
        exit();
    } else {
        $error = "Error assigning task: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assign Task to Volunteer</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; margin: 0; padding: 0; }
        .form-container { max-width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h2 { margin-top: 0; color: #2b2b85; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #444; }
        input[type="text"], input[type="date"], input[type="time"], textarea {
            width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;
        }
        textarea { resize: vertical; height: 100px; }
        .btn-submit { background-color: #2b2b85; color: white; padding: 10px 20px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; width: 100%; }
        .btn-submit:hover { opacity: 0.9; }
        .back-link { display: block; margin-top: 15px; text-align: center; color: #666; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <?php include 'includes/nav.php'; ?>

    <div class="form-container">
        <h2>Assign Task</h2>
        <?php if (isset($error)): ?>
            <p style="color: red;"><?php echo $error; ?></p>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Task Name</label>
                <input type="text" name="task_name" required placeholder="e.g., Community Cleanup">
            </div>
            <div class="form-group">
                <label>Task Date</label>
                <input type="date" name="task_date" required>
            </div>
            <div class="form-group">
                <label>Task Time</label>
                <input type="time" name="task_time" required>
            </div>
            <div class="form-group">
                <label>Task Description</label>
                <textarea name="task_description" required placeholder="Provide details about the task..."></textarea>
            </div>
            <button type="submit" class="btn-submit">Assign Task</button>
        </form>
        <a href="manage_volunteers.php" class="back-link">Cancel & Return to Management</a>
    </div>

</body>
</html>