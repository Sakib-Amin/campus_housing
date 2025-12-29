<?php
session_start();
require_once '../../config/db.php';

// Security: Only Renters allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Renter') {
    header("Location: ../../login.php");
    exit();
}

$renter_id = $_SESSION['user_id'];

// 1. Fetch rooms currently rented by this student
$stmt = $pdo->prepare("
    SELECT r.*, u.Name as OwnerName, u.Phone as OwnerPhone, u.Email as OwnerEmail
    FROM Room_Lists r 
    JOIN User u ON r.Owner_ID = u.User_ID 
    WHERE r.Renter_ID = ?
");
$stmt->execute([$renter_id]);
$my_bookings = $stmt->fetchAll();

// 2. Fetch Hired Helpers
$stmtHired = $pdo->prepare("SELECT * FROM Helpers WHERE Renter_ID = ?");
$stmtHired->execute([$renter_id]);
$hired_helpers = $stmtHired->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings - Campus Housing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .booking-card { border-left: 5px solid #2ecc71; border-radius: 10px; }
        .helper-card { border-left: 5px solid #6f42c1; border-radius: 10px; }
        .owner-contact { background: #f8f9fa; border-radius: 8px; padding: 10px; margin-top: 10px; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">← Back to Search</a>
        <span class="navbar-brand text-white">My Active Bookings</span>
    </div>
</nav>

<div class="container">
    <h3 class="mb-4">Your Active Rentals</h3>
    <?php if (count($my_bookings) > 0): ?>
        <div class="row">
            <?php foreach ($my_bookings as $booking): ?>
                <div class="col-md-10 mx-auto mb-4">
                    <div class="card shadow-sm booking-card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-7">
                                    <h4 class="text-primary"><?php echo $booking['Room_number']; ?></h4>
                                    <p class="text-muted mb-1"><strong>Location:</strong> <?php echo $booking['Location']; ?></p>
                                    <p class="mb-1"><strong>Type:</strong> <?php echo $booking['Room_type']; ?></p>
                                    <p class="mb-1"><strong>Rent:</strong> $<?php echo number_format($booking['Price'], 2); ?>/mo</p>
                                    <p class="small"><strong>Utilities:</strong> <?php echo $booking['Utilities_included']; ?></p>
                                </div>
                                <div class="col-md-5">
                                    <div class="owner-contact border">
                                        <h6 class="fw-bold">Owner Contact</h6>
                                        <p class="mb-0 small"><strong>Name:</strong> <?php echo $booking['OwnerName']; ?></p>
                                        <p class="mb-0 small"><strong>Phone:</strong> <?php echo $booking['OwnerPhone'] ?? 'N/A'; ?></p>
                                        <p class="mb-0 small"><strong>Email:</strong> <?php echo $booking['OwnerEmail']; ?></p>
                                    </div>
                                    <a href="../../actions/cancel_booking.php?room_id=<?php echo $booking['Room_ID']; ?>" 
                                       class="btn btn-outline-danger btn-sm w-100 mt-3"
                                       onclick="return confirm('Cancel this rental?')">Cancel Rental</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">You haven't rented any rooms yet.</div>
    <?php endif; ?>

    <hr class="my-5">
    <!-- <h3 class="mb-4">My Hired Helpers & Services</h3> -->
    <div class="d-flex justify-content-between align-items-center mb-4">
    <h3>My Hired Helpers</h3>
    <a href="helpers.php" class="btn btn-sm btn-outline-primary">+ Hire More Helpers</a>
    </div>
    <div class="row">
        <?php if (count($hired_helpers) > 0): ?>
            <?php foreach ($hired_helpers as $h): ?>
                <div class="col-md-4 mb-3">
                    <div class="card h-100 shadow-sm helper-card">
                        <div class="card-body">
                            <h5 class="text-dark"><?php echo htmlspecialchars($h['Service_Name']); ?></h5>
                            <p class="mb-1"><strong>Scheduled:</strong> <span class="text-primary"><?php echo $h['Service_Date'] ?: 'Date not set'; ?></span></p>
                            <p class="mb-1"><strong>Rate:</strong> $<?php echo number_format($h['Cost_Per_Hour'], 2); ?>/hr</p>
                            <p class="mb-2"><strong>Rating:</strong> <?php echo $h['Rating']; ?>/5 ⭐</p>
                            <span class="badge bg-success">Hired & Confirmed</span>

                            <div class="mt-3 pt-3 border-top">
                            <form action="../../actions/rate_helper.php" method="POST" class="d-flex align-items-center">
                            <input type="hidden" name="hire_id" value="<?php echo $h['Hire_ID']; ?>">
                            <select name="new_rating" class="form-select form-select-sm me-2" style="width: auto;">
                            <option value="5">5 ⭐</option>
                            <option value="4">4 ⭐</option>
                            <option value="3">3 ⭐</option>
                            <option value="2">2 ⭐</option>
                            <option value="1">1 ⭐</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-outline-primary">Rate</button>
                            <div class="mt-3">
                            <a href="../../actions/cancel_helper.php?hire_id=<?php echo $h['Hire_ID']; ?>" 
                            class="btn btn-sm btn-link text-danger w-100 text-decoration-none"
                            onclick="return confirm('Are you sure you want to cancel this service?')">
                            Cancel Service
                            </a>
                            </div>
                            </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-light border text-center">No helpers hired yet. <a href="helpers.php">Find help here.</a></div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>