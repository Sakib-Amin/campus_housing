<?php
session_start();
require_once '../../config/db.php';

// Security: Only Renters allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Renter') {
    header("Location: ../../login.php");
    exit();
}

// Fetch all AVAILABLE rooms (where Renter_ID is NULL)
$stmt = $pdo->query("SELECT r.*, u.Name as OwnerName 
                     FROM Room_Lists r 
                     JOIN User u ON r.Owner_ID = u.User_ID 
                     WHERE r.Renter_ID IS NULL");
$available_rooms = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Find Housing - Campus Housing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .room-card { border: none; border-radius: 15px; transition: 0.3s; }
        .room-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .price-tag { font-size: 1.25rem; font-weight: bold; color: #2ecc71; }
        .utility-badge { background: #e8f4fd; color: #2980b9; padding: 2px 8px; border-radius: 5px; font-size: 0.75rem; margin-right: 5px; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">Campus Housing</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#renterNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="renterNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="../events/my_events.php">Events</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../events/public_events.php">Community Events</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="matchmaking.php">
                    <i class="bi bi-people-fill"></i> Find Roommates
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="my_bookings.php">My Bookings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="profile.php">My Profile</a>
                </li>
            </ul>

            <div class="d-flex align-items-center">
                <span class="navbar-text text-white me-3">
                    Welcome, <b><?php echo htmlspecialchars($_SESSION['name']); ?></b>
                </span>
                <a href="../../actions/logout.php" class="btn btn-sm btn-outline-light border-0">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<div class="container">
    <h2 class="mb-4">Available Rooms Near Campus</h2>
    
    <div class="row">
        <?php if (count($available_rooms) > 0): ?>
            <?php foreach ($available_rooms as $room): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 room-card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <h5 class="card-title"><?php echo $room['Room_number']; ?></h5>
                                <span class="price-tag">$<?php echo $room['Price']; ?></span>
                            </div>
                            <h6 class="text-muted"><i class="bi bi-geo-alt"></i> <?php echo $room['Location']; ?></h6>
                            <hr>
                            <p class="mb-2"><strong>Type:</strong> <?php echo $room['Room_type']; ?></p>
                            <p class="mb-3">
                                <strong>Utilities:</strong><br>
                                <?php 
                                    $utils = explode(", ", $room['Utilities_included']);
                                    foreach($utils as $u) echo "<span class='utility-badge'>$u</span>";
                                ?>
                            </p>
                            <p class="small text-muted">Posted by: <?php echo $room['OwnerName']; ?></p>
                            <a href="../../actions/book_room.php?room_id=<?php echo $room['Room_ID']; ?>" 
                                class="btn btn-primary w-100" 
                                onclick="return confirm('Are you sure you want to request this room?')">
                                Request to Rent
                            </a>
                        </div>
                    </div>
                    
                </div>
                
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-warning">No rooms available at the moment. Check back later!</div>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>