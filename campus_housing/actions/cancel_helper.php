<?php
session_start();
require_once '../config/db.php';

if (isset($_GET['hire_id']) && $_SESSION['role'] === 'Renter') {
    $hire_id = $_GET['hire_id'];
    $renter_id = $_SESSION['user_id'];

    try {
        // Clear the renter and date info so the helper is "free" again
        $stmt = $pdo->prepare("UPDATE Helpers SET Renter_ID = NULL, Service_Date = NULL WHERE Hire_ID = ? AND Renter_ID = ?");
        
        if ($stmt->execute([$hire_id, $renter_id])) {
            header("Location: ../views/renter/my_bookings.php?msg=cancelled");
            exit();
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}