<?php
session_start();
require_once '../../config/db.php';

// Check if ANY user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role']; // Store role to customize the UI

$stmt = $pdo->prepare("SELECT * FROM Events WHERE User_ID = ? ORDER BY Event_Date ASC");
$stmt->execute([$user_id]);
$events = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Events - Campus Housing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark <?php echo ($role === 'Owner') ? 'bg-dark' : 'bg-primary'; ?> mb-4">
    <div class="container">
        <a class="navbar-brand" href="../<?php echo strtolower($role); ?>/dashboard.php">← Back to Dashboard</a>
        <span class="navbar-brand">Event Management (Logged as <?php echo $role; ?>)</span>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Your Hosted Events</h3>
        <a href="create_event.php" class="btn btn-success">Create New Event</a>
    </div>

    <div class="row">
        <?php if (count($events) > 0): ?>
            <?php foreach ($events as $e): ?>
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title text-success"><?php echo htmlspecialchars($e['Event_type']); ?></h5>
                            <h6 class="card-subtitle mb-2 text-muted">
                                <?php echo date("F j, Y", strtotime($e['Event_Date'])); ?> at 
                                <?php echo date("g:i A", strtotime($e['Event_Time'])); ?>
                            </h6>
                            <p class="card-text"><?php echo htmlspecialchars($e['Description']); ?></p>
                        </div>
                        <div class="card-footer bg-white">
                            <a href="../../actions/delete_event.php?id=<?php echo $e['Event_ID']; ?>" 
                            class="btn btn-sm btn-outline-danger" 
                            onclick="return confirm('Are you sure you want to cancel this event?')">
                            Delete Event
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">You haven't created any events yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>