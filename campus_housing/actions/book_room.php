<?php
session_start();
require_once '../config/db.php';

// 1. Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Renter') {
    die("Access Denied.");
}

if (isset($_GET['room_id'])) {
    $room_id = $_GET['room_id'];
    $renter_id = $_SESSION['user_id'];

    try {
        // Ensure connection is alive
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $pdo->beginTransaction();

        // 2. Update the Room_Lists table
        // We add "AND Renter_ID IS NULL" to prevent double-booking if two people click at once
        $stmt = $pdo->prepare("UPDATE Room_Lists SET Renter_ID = ? WHERE Room_ID = ? AND Renter_ID IS NULL");
        $stmt->execute([$renter_id, $room_id]);

        // Check if any row was actually updated
        if ($stmt->rowCount() === 0) {
            throw new Exception("Room is already taken or does not exist.");
        }

        // 3. Add record to Renter_Rents_RoomList
        // 3. Add record to Renter_Rents_RoomList (Using IGNORE to prevent 1062 error)
        $stmt2 = $pdo->prepare("INSERT IGNORE INTO Renter_Rents_RoomList (Renter_ID, Room_ID) VALUES (?, ?)");
        $stmt2->execute([$renter_id, $room_id]);

        $pdo->commit();

        echo "<script>alert('Booking Successful!'); window.location.href = '../views/renter/my_bookings.php';</script>";

    } catch (Exception $e) {
        // Only rollback if the transaction is actually active
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        
        // Friendly error message
        echo "Error: " . $e->getMessage();
        echo "<br><a href='../views/renter/dashboard.php'>Go back to dashboard</a>";
    }
} else {
    header("Location: ../views/renter/dashboard.php");
}