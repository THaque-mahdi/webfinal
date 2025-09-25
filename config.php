<?php
// Simple database connection
$host = "localhost";
$dbname = "roaming_routes";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Start session
session_start();

// Simple function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
?>