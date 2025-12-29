<?php
session_start();
require_once '../../config/db.php';

if (!isset($_SESSION['user_id'])) header("Location: ../../login.php");

$user_id = $_SESSION['user_id'];

// Fetch current details
$stmt = $pdo->prepare("SELECT Name, Email, Phone, Address FROM User WHERE User_ID = ?");
$stmt->execute([$user_id]);
$owner = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Owner Profile Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-5">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">← Back to Dashboard</a>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow border-0">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold text-center">Update Profile Settings</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="../../actions/update_owner_profile.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($owner['Name']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($owner['Email']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Contact Number</label>
                                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($owner['Phone']); ?>">
                            </div>
                            <div class="mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" 
                            value="<?php echo htmlspecialchars($owner['Address']); ?>"> 
                            </div>
                            <hr>
                            <div class="mb-3">
                                <label class="form-label text-muted">New Password (Leave blank to keep current)</label>
                                <input type="password" name="password" class="form-control" placeholder="********">
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-dark btn-lg">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>