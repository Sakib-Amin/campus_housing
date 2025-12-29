<?php
session_start();
session_unset();    // Clear all variables
session_destroy();  // Destroy the session
header("Location: ../login.php"); // Send them back to login
exit();