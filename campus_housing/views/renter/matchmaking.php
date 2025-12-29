<?php
session_start();
require_once '../../config/db.php';

// Security: Ensure only Renters can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Renter') {
    header("Location: ../../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    // --- NEW SECTION: FETCH CURRENT USER DATA ---
    // This defines the $renter variable so your form doesn't throw errors
    $stmt_me = $pdo->prepare("SELECT * FROM User WHERE User_ID = ?");
    $stmt_me->execute([$user_id]);
    $renter = $stmt_me->fetch();

    if (!$renter) {
        die("User profile not found.");
    }
    // --------------------------------------------

    /** * MATCHMAKING LOGIC: */
    $query = "
        SELECT u.*, 
        (
            (IF(u.smoker = (SELECT smoker FROM User WHERE User_ID = ?), 25, 0)) +
            (IF(u.sleep_habit = (SELECT sleep_habit FROM User WHERE User_ID = ?), 25, 0)) +
            (IF(u.noise_tolerance = (SELECT noise_tolerance FROM User WHERE User_ID = ?), 25, 0)) +
            (IF(ABS(u.cleanliness - (SELECT cleanliness FROM User WHERE User_ID = ?)) <= 1, 25, 0))
        ) AS match_score,
        r.Budget, r.Lifestyle
        FROM User u
        JOIN Renter r ON u.User_ID = r.Renter_ID
        WHERE u.Role = 'Renter' AND u.User_ID != ?
        HAVING match_score > 0
        ORDER BY match_score DESC
    ";

    $stmt = $pdo->prepare($query);
    $stmt->execute([$user_id, $user_id, $user_id, $user_id, $user_id]);
    $matches = $stmt->fetchAll();

} catch (PDOException $e) {
    die("Matchmaking Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Roommate Matchmaking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .match-badge {
            font-size: 1.2rem;
            border-radius: 50px;
            padding: 5px 15px;
        }
        .progress { height: 10px; border-radius: 5px; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php"><i class="bi bi-arrow-left"></i> Dashboard</a>
        <span class="navbar-text text-white">Find Your Perfect Roommate</span>
    </div>
</nav>

<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h3>Suggested Matches</h3>
            <p class="text-muted">We compared your lifestyle habits with other students to find these matches.</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="profile.php" class="btn btn-outline-primary">Update My Habits</a>
        </div>
    </div>

    <div class="row">
        <?php if (count($matches) > 0): ?>
            <?php foreach ($matches as $m): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="card-title mb-0"><?php echo htmlspecialchars($m['Name']); ?></h5>
                                <span class="badge <?php echo ($m['match_score'] >= 75) ? 'bg-success' : 'bg-primary'; ?> match-badge">
                                    <?php echo $m['match_score']; ?>%
                                </span>
                            </div>

                            <p class="text-muted small mb-3">
                                <i class="bi bi-wallet2"></i> Budget: $<?php echo number_class($m['Budget'] ?? 0); ?>/mo
                            </p>

                            <div class="mb-2 small">
                                <strong>Habits:</strong><br>
                                <span class="badge bg-light text-dark border me-1">🚭 Smoker: <?php echo $m['smoker']; ?></span>
                                <span class="badge bg-light text-dark border me-1">🌙 <?php echo $m['sleep_habit']; ?></span>
                                <span class="badge bg-light text-dark border me-1">🔊 <?php echo $m['noise_tolerance']; ?></span>
                            </div>

                            <div class="mt-3">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span>Compatibility</span>
                                    <span><?php echo $m['match_score']; ?>%</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar <?php echo ($m['match_score'] >= 75) ? 'bg-success' : 'bg-info'; ?>" 
                                         role="progressbar" style="width: <?php echo $m['match_score']; ?>%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0 d-grid">
                            <a href="mailto:<?php echo $m['Email']; ?>" class="btn btn-primary">
                                <i class="bi bi-envelope"></i> Send Message
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-emoji-frown display-1 text-muted"></i>
                <h4 class="mt-3">No matches found yet.</h4>
                <p class="text-muted">Try updating your preferences or wait for more students to join!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php 
// Simple helper to format numbers
function number_class($num) { return number_format((float)$num, 0); } 
?>
</body>
</html>