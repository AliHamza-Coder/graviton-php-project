<?php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'graviton_db';

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS);
if (!$conn) {
  die('Database connection failed');
}
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$DB_NAME`");
mysqli_select_db($conn, $DB_NAME);
$ADMIN_EMAIL = 'admin@gmail.com';
$ADMIN_PASS = 'admin123';
$createUsers = "CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
mysqli_query($conn, $createUsers);
$createContacts = "CREATE TABLE IF NOT EXISTS contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
mysqli_query($conn, $createContacts);
?>
