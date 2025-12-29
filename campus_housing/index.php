<?php
// Include the database connection
require_once 'config/db.php';

try {
    // Try to fetch the list of tables as a test
    $query = $pdo->query("SHOW TABLES");
    $tables = $query->fetchAll(PDO::FETCH_COLUMN);

    echo "<h1>✅ Success! PHP is connected to MySQL.</h1>";
    echo "<h3>Tables found in database:</h3>";
    echo "<ul>";
    foreach ($tables as $table) {
        echo "<li>$table</li>";
    }
    echo "</ul>";

} catch (PDOException $e) {
    echo "<h1>❌ Connection Failed:</h1> " . $e->getMessage();
}
?>