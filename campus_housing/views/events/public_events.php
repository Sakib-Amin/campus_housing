<?php
session_start();
require_once '../../config/db.php';

try {
    // I updated 'Users' to 'User' and 'User_ID' to match your schema
    $stmt = $pdo->prepare("
        SELECT Events.*, User.Name as Host_Name 
        FROM Events 
        JOIN User ON Events.User_ID = User.User_ID 
        ORDER BY Event_Date ASC
    ");
    $stmt->execute();
    $all_events = $stmt->fetchAll();
} catch (PDOException $e) {
    // This will show a cleaner error if it fails again
    die("Database Error: " . $e->getMessage());
}
$dashboard_link = ($_SESSION['role'] === 'Owner') ? '../owner/dashboard.php' : '../renter/dashboard.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Community Bulletin - Campus Housing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Campus Events</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#eventNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="eventNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $dashboard_link; ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="create_event.php">
                        <i class="bi bi-plus-circle"></i> Host an Event
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="my_events.php">
                        <i class="bi bi-calendar-check"></i> My Events
                    </a>
                </li>
            </ul>
            
            <div class="d-flex align-items-center">
                <span class="navbar-text text-white me-3">
                    Logged in as: <strong><?php echo $_SESSION['name']; ?></strong>
                </span>
                <a href="../../actions/logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
            </div>
        </div>
    </div>
</nav>

<div class="container">
    <h3 class="mb-4">Community Bulletin Board</h3>
    <div class="row">
        <?php if (count($all_events) > 0): ?>
            <?php foreach ($all_events as $e): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <span class="badge bg-primary mb-2"><?php echo htmlspecialchars($e['Event_type']); ?></span>
                                <small class="text-muted"><?php echo $e['Event_Date']; ?></small>
                            </div>
                            <h5 class="card-title"><?php echo htmlspecialchars($e['Description']); ?></h5>
                            <p class="card-text text-muted">
                                <i class="bi bi-clock"></i> <?php echo date("g:i A", strtotime($e['Event_Time'])); ?>
                            </p>
                        </div>
                        <div class="card-footer bg-white border-0">
                            <small>Hosted by: <strong><?php echo htmlspecialchars($e['Host_Name']); ?></strong></small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">No upcoming events found.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>