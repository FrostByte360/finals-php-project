
<?php

// =====================================================
// DATABASE CONNECTION
// TALISAY CITY BOARDING HOUSE INQUIRY SYSTEM
// =====================================================

// Database configuration
$host = "localhost";
$dbname = "talisay_bhis";
$username = "root";
$password = "";

// PDO connection options
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false
];

try {

    // Establish database connection
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        $options
    );

} catch (PDOException $e) {

    // Log the actual error on the server.
    error_log("Database connection failed: " . $e->getMessage());

    // Display a generic message to the visitor.
    exit("Unable to connect to the database. Please try again later.");

}

?>
