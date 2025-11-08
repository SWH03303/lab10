<?php
session_start();
require_once("settings.php");
include "Reusable/header.php";

$conn = mysqli_connect($host, $username, $password, $database);

// Get form data
$username = trim($_SESSION['username']);
$password = trim($_POST['password']);

// Insert user into the database
$sql = "UPDATE users SET password='$password' WHERE username='$username'";
$query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
$result = mysqli_query($conn, $sql);

if ($result) {
  echo "✅ Information change successful. You can now return <a href='index.php'>home</a>.";
} else {
  echo "❌ Information change failed. Please try again.";
}


include "Reusable/footer.php";
?>