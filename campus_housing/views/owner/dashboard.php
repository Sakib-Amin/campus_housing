<?php
session_start();
require_once '../../config/db.php';

// Security: Kick out anyone who isn't an Owner
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Owner') {
    header("Location: ../../login.php");
    exit();
}

$owner_id = $_SESSION['user_id'];

// Fetch only the rooms belonging to THIS owner
$stmt = $pdo->prepare("SELECT r.*, u.Name as TenantName 
    FROM Room_Lists r 
    LEFT JOIN User u ON r.Renter_ID = u.User_ID 
    WHERE r.Owner_ID = ?");
$stmt->execute([$owner_id]);
$my_rooms = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Owner Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <span class="navbar-brand">Campus Housing - Owner Portal</span>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="../events/public_events.php">View All Events</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../events/my_events.php">
                         Manage Events
                    </a>
                </li>
                </ul>
            
            <div class="d-flex align-items-center">
                <span class="text-light me-3">
                    <i class="bi bi-person-circle"></i> Welcome, <?php echo $_SESSION['name']; ?>
                </span>
                <a href="../../actions/logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-3">
            <div class="list-group shadow-sm">
                <a href="dashboard.php" class="list-group-item list-group-item-action active">My Dashboard</a>
                <a href="add_room.php" class="list-group-item list-group-item-action">Post a New Room</a>
                <a href="#" class="list-group-item list-group-item-action">View Bookings</a>
                <a href="profile.php" class="list-group-item list-group-item-action">Profile Settings</a>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title mb-4">Your Property Listings</h4>
                    
                    <?php if (count($my_rooms) > 0): ?>
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Room #</th>
                                    <th>Location</th>
                                    <th>Price</th>
                                    <th>Type</th>
                                    <th>Utilities</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($my_rooms as $room): ?>
                                <tr>
                                    <td><?php echo $room['Room_number']; ?></td>
                                    <td><?php echo $room['Location']; ?></td>
                                    <td>$<?php echo number_format($room['Price'], 2); ?></td>
                                    <td><?php echo $room['Room_type']; ?></td>
                                    <td><small><?php echo $room['Utilities_included']; ?></small></td>
                                    <td>
                                        <?php if ($room['Renter_ID']): ?>
                                        <span class="badge bg-danger">
                                        Requested by: <?php echo htmlspecialchars($room['TenantName']); ?>
                                        </span>
                                        <?php else: ?>
                                        <span class="badge bg-success">Available</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="alert alert-info">
                            You haven't listed any rooms yet. <a href="add_room.php">Click here to add your first room.</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>