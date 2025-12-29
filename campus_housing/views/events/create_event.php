<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: ../../login.php");
$role = $_SESSION['role'] ?? 'Renter';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Event - Campus Housing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark <?php echo ($role === 'Owner') ? 'bg-dark' : 'bg-primary'; ?> mb-5 shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="my_events.php">
            <i class="bi bi-arrow-left"></i> Back to My Events
        </a>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 text-center fw-bold">🚀 Host a New Event</h5>
                </div>
                <div class="card-body p-4">
                    <form action="../../actions/host_event.php" method="POST">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Event Type</label>
                            <input type="text" name="event_type" class="form-control" 
                                   placeholder="e.g. Study Group, Open House, BBQ" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Date</label>
                                <input type="date" name="event_date" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Time</label>
                                <input type="time" name="event_time" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control" rows="4" 
                                      placeholder="What should people know about this event?" required></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn <?php echo ($role === 'Owner') ? 'btn-dark' : 'btn-primary'; ?> btn-lg">
                                Publish Event
                            </button>
                            <a href="my_events.php" class="btn btn-link text-muted">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>