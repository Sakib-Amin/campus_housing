<?php
session_start();
require_once '../config/db.php';

// Security check: Ensure the user is logged in as an Owner
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Owner') {
    die("Access Denied.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Collect standard text data
    $room_no  = $_POST['room_number'];
    $price    = $_POST['price'];
    $type     = $_POST['room_type'];
    $location = $_POST['location'];
    $owner_id = $_SESSION['user_id']; 

    // 2. Handle the Utilities (The Checkboxes)
    // If the user checked boxes, they come as an array. We convert it to a string.
    if (isset($_POST['utilities']) && !empty($_POST['utilities'])) {
        $utilities = implode(", ", $_POST['utilities']); 
    } else {
        $utilities = "No utilities included"; // Default text if nothing is checked
    }

    try {
        // 3. Prepare the SQL (Notice Utilities_included is now in the list)
        $sql = "INSERT INTO Room_Lists (Room_number, Price, Room_type, Location, Utilities_included, Owner_ID) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        
        // 4. Execute with all variables
        $stmt->execute([$room_no, $price, $type, $location, $utilities, $owner_id]);

       // ... inside your catch/try block after $stmt->execute() ...

echo "
<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Success</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    <style>
        body { background-color: #f4f7f6; display: flex; align-items: center; justify-content: center; height: 100vh; font-family: 'Inter', sans-serif; }
        .success-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); text-align: center; max-width: 400px; }
        .icon-circle { width: 80px; height: 80px; background: #d1e7dd; color: #0f5132; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 40px; }
        .btn-dashboard { background-color: #4e73df; border: none; padding: 10px 25px; border-radius: 8px; font-weight: 600; text-decoration: none; color: white; display: inline-block; transition: 0.3s; }
        .btn-dashboard:hover { background-color: #2e59d9; transform: translateY(-2px); color: white; }
        .progress-bar { height: 4px; background: #4e73df; width: 0%; margin-top: 20px; transition: width 3s linear; }
    </style>
</head>
<body>
    <div class='success-card'>
        <div class='icon-circle'>✓</div>
        <h2 class='fw-bold'>Room Posted!</h2>
        <p class='text-muted'>Your listing is now live. Redirecting you to your dashboard in 3 seconds...</p>
        <a href='../views/owner/dashboard.php' class='btn-dashboard'>View My Listings</a>
        <div class='progress-bar' id='bar'></div>
    </div>

    <script>
        // Start the progress bar animation
        setTimeout(() => { document.getElementById('bar').style.width = '100%'; }, 50);
        // Automatic redirect after 3 seconds
        setTimeout(() => { window.location.href = '../views/owner/dashboard.php'; }, 3000);
    </script>
</body>
</html>
";

    } catch (PDOException $e) {
        echo "Error saving room: " . $e->getMessage();
    }
}