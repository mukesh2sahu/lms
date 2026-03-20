<?php
require_once '../config/db.php';

try {
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<h1>Database Connection Successful!</h1>";
    echo "<h3>Tables found:</h3><ul>";
    foreach ($tables as $table) {
        echo "<li>$table</li>";
    }
    echo "</ul><br><a href='../index.php'>Go to Home</a>";
} catch (PDOException $e) {
    echo "<h1>Connection Failed: " . $e->getMessage() . "</h1>";
}
?>
