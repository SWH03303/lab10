<?php
session_start();
require_once("settings.php");
include "Reusable/header.php";

$conn = mysqli_connect($host, $username, $password, $database);

// Get user input
$username = trim($_POST['username']);
$password = trim($_POST['password']);

// Simple query to check credentials
$query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if ($user) {
  $_SESSION['username'] = $user['username'];
  header("Location: index.php");
  exit();
} else {
  echo "<p>❌ Incorrect username or password.</p>";
  echo "<p><a href='login.php'>Login</a></p>";
  echo "<p><a href='index.php'>Home</a></p>";
}


include "Reusable/footer.php";
?>