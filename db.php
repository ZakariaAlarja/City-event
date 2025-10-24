<?php
/**
 * Database Connection File
 * 
 * For local development (XAMPP/Laragon):
 * - host: localhost
 * - username: root
 * - password: (empty)
 * 
 * For InfinityFree hosting:
 * - Change these values to your InfinityFree database credentials
 * - Find them in: Control Panel > MySQL Databases
 */

$host = 'localhost';
$dbname = 'events_city';
$username = 'root';
$password = '';

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8 for proper text encoding
$conn->set_charset("utf8mb4");
?>

