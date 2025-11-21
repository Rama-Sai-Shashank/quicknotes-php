<?php
// db.php
$host = "sql203.infinityfree.com";   // from dashboard
$user = "if0_40474434";              // MySQL username
$pass = "Mahitha127";        // your MySQL password
$db   = "if0_40474434_id123456_quicknotes"; // your database name

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
