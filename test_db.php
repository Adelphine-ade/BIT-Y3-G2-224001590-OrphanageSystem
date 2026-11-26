<?php

$host = '127.0.0.1';
$port = '3306';
$user = 'root';
$password = '';

try {
    // Connect without selecting a database
    $pdo = new PDO(
        "mysql:host=$host;port=$port;charset=utf8mb4",
        $user,
        $password
    );

    echo "<h2>MySQL Connection Successful!</h2>";

    echo "<h3>Available databases:</h3>";

    $databases = $pdo->query("SHOW DATABASES")->fetchAll(PDO::FETCH_COLUMN);

    foreach ($databases as $database) {
        echo htmlspecialchars($database) . "<br>";
    }

    echo "<hr>";

    echo "<h3>Database selection test:</h3>";

    $pdo->exec("USE orphanage_management");

    echo "<p style='color:green'>SUCCESS! orphanage_management selected.</p>";

} catch (PDOException $e) {
    echo "<p style='color:red'>ERROR: ";
    echo htmlspecialchars($e->getMessage());
    echo "</p>";
}
