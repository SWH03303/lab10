<?php
session_start();
require_once("settings.php");
include "Reusable/header.php";

$conn = mysqli_connect($host, $username, $password, $database);

// Get form data
$username = trim($_POST['username']);
$password = trim($_POST['password']);

// Insert user into the database
$query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
$result = mysqli_query($conn, $query);

if ($result) {
  echo "✅ Signup successful. You can now <a href='login.php'>login</a>.";
} else {
  echo "❌ Signup failed. Please try again.";
}


include "Reusable/footer.php";
?>