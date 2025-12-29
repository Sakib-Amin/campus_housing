<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['hire_id'])) {
    $hire_id = $_POST['hire_id'];
    $service_date = $_POST['service_date'];
    $renter_id = $_SESSION['user_id'];

    try {
        // Update both Renter_ID and Service_Date
        $stmt = $pdo->prepare("UPDATE Helpers 
                               SET Renter_ID = ?, Service_Date = ? 
                               WHERE Hire_ID = ? AND Renter_ID IS NULL");
        
        if ($stmt->execute([$renter_id, $service_date, $hire_id])) {
            echo "<script>alert('Service booked for $service_date!'); window.location.href='../views/renter/my_bookings.php';</script>";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}