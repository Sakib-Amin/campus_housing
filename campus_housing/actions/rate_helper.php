<?php
session_start();
require_once '../config/db.php'; // Ensure this path is correct

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['hire_id'])) {
    $hire_id = $_POST['hire_id'];
    $new_rating = $_POST['new_rating'];
    $renter_id = $_SESSION['user_id'];

    try {
        // This SQL command is what updates the value in the DB
        $stmt = $pdo->prepare("UPDATE Helpers SET Rating = ? WHERE Hire_ID = ? AND Renter_ID = ?");
        
        if ($stmt->execute([$new_rating, $hire_id, $renter_id])) {
            // Redirect back to see the change
            header("Location: ../views/renter/my_bookings.php?status=updated");
            exit();
        }
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
} else {
    echo "Invalid Request";
}