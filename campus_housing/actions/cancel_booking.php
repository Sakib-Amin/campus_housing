<?php
session_start();
require_once '../config/db.php';

// Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Renter') {
    die("Unauthorized access.");
}

if (isset($_GET['room_id'])) {
    $room_id = $_GET['room_id'];
    $renter_id = $_SESSION['user_id'];

    try {
        // We only allow the update if the room currently belongs to THIS renter
        $stmt = $pdo->prepare("UPDATE Room_Lists SET Renter_ID = NULL WHERE Room_ID = ? AND Renter_ID = ?");
        $stmt->execute([$room_id, $renter_id]);

        echo "
        <script>
            alert('Booking cancelled successfully.');
            window.location.href = '../views/renter/my_bookings.php';
        </script>";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}