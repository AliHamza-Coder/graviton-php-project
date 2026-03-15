<?php
session_start();

// Destroy session
$_SESSION = [];
session_destroy();

// Delete cookies
if (isset($_COOKIE['user_name'])) {
  setcookie('user_name', '', time() - 3600, '/');
}
if (isset($_COOKIE['last_login'])) {
  setcookie('last_login', '', time() - 3600, '/');
}

// Redirect to login
header('Location: login.php');
exit;
?>
