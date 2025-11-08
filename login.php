<?php
include "Reusable/header.php";
require_once("settings.php");
?>

<body>
  <h2>Login</h2>  
  <form method="post" action="loginValidation.php">
    <p>Username:</p>
    <input type="text" name="username" required>
    <p>Password:</p>
    <input type="text" name="password" required>

    <input type="submit" value="login">
  </form>
</body>

<?php include "Reusable/footer.php"; ?>