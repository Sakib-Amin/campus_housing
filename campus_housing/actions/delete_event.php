<?php
session_start();
require_once '../config/db.php';

// Security: Make sure a user is logged in and an ID is provided
if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $event_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    try {
        // We add User_ID = ? to ensure a user can only delete THEIR OWN events
        $stmt = $pdo->prepare("DELETE FROM Events WHERE Event_ID = ? AND User_ID = ?");
        
        if ($stmt->execute([$event_id, $user_id])) {
            // Redirect back to the events list
            header("Location: ../views/events/my_events.php?msg=deleted");
            exit();
        }
    } catch (PDOException $e) {
        die("Error deleting record: " . $e->getMessage());
    }
} else {
    header("Location: ../views/events/my_events.php");
    exit();
}