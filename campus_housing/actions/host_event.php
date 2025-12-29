<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $date    = $_POST['event_date'];
    $time    = $_POST['event_time'];
    $type    = $_POST['event_type'];
    $desc    = $_POST['description'];

    try {
        $stmt = $pdo->prepare("INSERT INTO Events (User_ID, Event_Date, Event_Time, Event_type, Description) VALUES (?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$user_id, $date, $time, $type, $desc])) {
            
            // THIS IS THE LINE THAT TAKES YOU TO THE PAGE
            // We go UP one level (out of actions) and into views/events/
            header("Location: ../views/events/my_events.php");
            exit(); // Always put exit() after a header redirect!
            
        }
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
}
?>