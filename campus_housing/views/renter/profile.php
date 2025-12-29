<?php
session_start();
require_once '../../config/db.php';

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Renter') {
    header("Location: ../../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    // We join User and Renter tables to get both personal info and habits/budget
    $stmt = $pdo->prepare("
        SELECT u.*, r.Budget, r.Lifestyle 
        FROM User u 
        LEFT JOIN Renter r ON u.User_ID = r.Renter_ID 
        WHERE u.User_ID = ?
    ");
    $stmt->execute([$user_id]);
    $renter = $stmt->fetch();

    if (!$renter) {
        die("Profile not found in database.");
    }
} catch (PDOException $e) {
    die("Error fetching profile: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile - Campus Housing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <a href="dashboard.php" class="btn btn-link mb-3">← Back to Dashboard</a>
            <div class="card shadow">
                <div class="card-header bg-primary text-white"><h4>Complete Your Renter Profile</h4></div>
                <div class="card-body">
                    <form action="../../actions/update_profile.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Monthly Budget ($)</label>
                                <input type="number" name="budget" class="form-control" value="<?php echo $profile['Budget'] ?? ''; ?>" placeholder="e.g. 500">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">University Name</label>
                                <input type="text" name="uni_name" class="form-control" value="<?php echo $profile['Uni_Name'] ?? ''; ?>" placeholder="e.g. Dhaka University">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Preferred City/Region</label>
                            <input type="text" name="city" class="form-control" value="<?php echo $profile['City'] ?? ''; ?>" placeholder="e.g. Banani">
                        </div>

                        <h5 class="mt-4 text-primary">Matchmaking Preferences</h5>
                        
                        <div class="row">
                        <div class="col-md-6 mb-3">
                        <label class="form-label">Are you a smoker?</label>
                        <select name="smoker" class="form-select">
                        <option value="No" <?php echo ($renter['smoker'] == 'No') ? 'selected' : ''; ?>>No</option>
                        <option value="Yes" <?php echo ($renter['smoker'] == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                        </select>
                        </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Sleep Habit</label>
                                <select name="sleep_habit" class="form-select">
                                    <option value="Early Bird" <?php echo ($renter['sleep_habit'] == 'Early Bird') ? 'selected' : ''; ?>>Early Bird</option>
                                    <option value="Night Owl" <?php echo ($renter['sleep_habit'] == 'Night Owl') ? 'selected' : ''; ?>>Night Owl</option>
                                    <option value="Flexible" <?php echo ($renter['sleep_habit'] == 'Flexible') ? 'selected' : ''; ?>>Flexible</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Cleanliness (1-5)</label>
                                <input type="range" name="cleanliness" class="form-range" min="1" max="5" value="<?php echo $renter['cleanliness']; ?>">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Noise Tolerance</label>
                                <select name="noise_tolerance" class="form-select">
                                    <option value="Quiet" <?php echo ($renter['noise_tolerance'] == 'Quiet') ? 'selected' : ''; ?>>Quiet</option>
                                    <option value="Moderate" <?php echo ($renter['noise_tolerance'] == 'Moderate') ? 'selected' : ''; ?>>Moderate</option>
                                    <option value="Social" <?php echo ($renter['noise_tolerance'] == 'Social') ? 'selected' : ''; ?>>Social</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Lifestyle / Notes</label>
                            <textarea name="lifestyle" class="form-control" rows="3" placeholder="e.g. Quiet, non-smoker, prefers study-friendly environment"><?php echo $profile['Lifestyle'] ?? ''; ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Save Profile Details</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>