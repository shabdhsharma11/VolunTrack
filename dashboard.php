<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'includes/db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$volunteer_id = $_SESSION['user_id'];
$volunteer_name = $_SESSION['name'] ?? "Volunteer";
$role = $_SESSION['role'] ?? "volunteer";

// Fetch all tasks for this volunteer from the database
$sql = "SELECT * FROM tasks WHERE volunteer_id = $volunteer_id ORDER BY task_date ASC, task_time ASC";
$result = $conn->query($sql);

$upcoming_tasks = [];
$completed_tasks = [];
$current_time = time(); // PHP's live local timestamp

if ($result && $result->num_rows > 0) {
    while ($task = $result->fetch_assoc()) {
        $task_timestamp = strtotime($task['task_date'] . ' ' . $task['task_time']);
        
        // If task time is in the future, put in upcoming; otherwise completed
        if ($task_timestamp >= $current_time) {
            $upcoming_tasks[] = $task;
        } else {
            $completed_tasks[] = $task;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Volunteer Dashboard</title>
    <style>
        /* Base Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
        }
        .dashboard-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }
        h1 {
            color: #2b2b85;
            margin-bottom: 5px;
        }
        .subtitle {
            color: #666;
            margin-bottom: 30px;
        }
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .card h2 {
            font-size: 1.2rem;
            color: #2b2b85;
            margin-top: 0;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .task-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .task-item {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 12px;
        }
        .task-title {
            font-weight: bold;
            color: #1f2937;
            font-size: 1.05rem;
        }
        .task-meta {
            display: flex;
            gap: 15px;
            margin-top: 8px;
            font-size: 0.85rem;
            color: #6b7280;
        }
    </style>
</head>
<body>

    <?php include 'includes/nav.php'; ?>

    <div class="dashboard-container">
        <h1>Welcome, <?php echo htmlspecialchars($volunteer_name); ?>!</h1>
        <p class="subtitle">Your Volunteer Dashboard | Logged in as <strong><?php echo htmlspecialchars($role); ?></strong></p>

        <div class="dashboard-grid">
            <!-- Upcoming Tasks Card -->
            <div class="card">
                <h2>📅 Upcoming Tasks</h2>
                <ul class="task-list">
                    <?php if (!empty($upcoming_tasks)): ?>
                        <?php foreach($upcoming_tasks as $task): ?>
                            <li class="task-item">
                                <div class="task-title"><?php echo htmlspecialchars($task['task_name']); ?></div>
                                <div class="task-meta">
                                    <span>📅 <?php echo htmlspecialchars($task['task_date']); ?></span>
                                    <span>🕒 <?php echo htmlspecialchars($task['task_time']); ?></span>
                                </div>
                                <?php if (!empty($task['task_description'])): ?>
                                    <p style="font-size: 0.9rem; color: #4b5563; margin: 8px 0 0 0;"><?php echo htmlspecialchars($task['task_description']); ?></p>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="task-item" style="text-align: center; color: #6b7280;">No upcoming tasks scheduled right now.</li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Completed Tasks Card -->
            <div class="card">
                <h2>✅ Completed Tasks</h2>
                <ul class="task-list">
                    <?php if (!empty($completed_tasks)): ?>
                        <?php foreach($completed_tasks as $task): ?>
                            <li class="task-item">
                                <div class="task-title"><?php echo htmlspecialchars($task['task_name']); ?></div>
                                <div class="task-meta">
                                    <span>📅 <?php echo htmlspecialchars($task['task_date']); ?></span>
                                    <span>🕒 <?php echo htmlspecialchars($task['task_time']); ?></span>
                                </div>
                                <?php if (!empty($task['task_description'])): ?>
                                    <p style="font-size: 0.9rem; color: #4b5563; margin: 8px 0 0 0;"><?php echo htmlspecialchars($task['task_description']); ?></p>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="task-item" style="text-align: center; color: #6b7280;">You haven't completed any tasks yet.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>

</body>
</html>