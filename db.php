<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "crud_app";

$conn = new mysqli($host, $username, $password);

if ($conn->connect_error) {
    die("Database server connection failed: " . $conn->connect_error);
}

if (!$conn->query("CREATE DATABASE IF NOT EXISTS `$database`")) {
    die("Database creation failed: " . $conn->error);
}

if (!$conn->select_db($database)) {
    die("Database selection failed: " . $conn->error);
}

$createUsersTable = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL
)";

if (!$conn->query($createUsersTable)) {
    die("Users table setup failed: " . $conn->error);
}
?>
