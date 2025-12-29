<?php
session_start();
require_once '../../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Renter') {
    header("Location: ../../login.php");
    exit();
}

// Fetch available helpers (those not currently hired)
$stmt = $pdo->query("SELECT * FROM Helpers WHERE Renter_ID IS NULL");
$helpers = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hire Helpers - Campus Housing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .helper-card { border: none; border-radius: 12px; transition: 0.3s; border-top: 4px solid #6f42c1; }
        .helper-card:hover { transform: scale(1.02); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .price-badge { background: #f3e5f5; color: #6f42c1; font-weight: bold; padding: 5px 10px; border-radius: 20px; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">← Back to Dashboard</a>
        <span class="navbar-brand">Student Services & Helpers</span>
    </div>
</nav>

<div class="container">
    <div class="row">
        <?php foreach ($helpers as $h): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 helper-card shadow-sm">
                    <div class="card-body text-center">
                        <div class="mb-3"><i class="bi bi-person-badge fs-1 text-primary"></i></div>
                        <h5 class="card-title"><?php echo htmlspecialchars($h['Service_Name']); ?></h5>
                        <p class="price-badge mb-3">$<?php echo number_format($h['Cost_Per_Hour'], 2); ?> / hour</p>
                        <p class="text-muted small">Professional assistance for your campus move or cleaning.</p>
                        <form action="../../actions/hire_helper.php" method="POST">
                        <input type="hidden" name="hire_id" value="<?php echo $h['Hire_ID']; ?>">
    
                            <div class="mb-3 text-start">
                            <label class="small fw-bold">Select Service Date:</label>
                            <input type="date" name="service_date" class="form-control form-control-sm" required>
                            </div>

                        <button type="submit" class="btn btn-primary w-100">Confirm Hire</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>