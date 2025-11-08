<?php
include "Reusable/header.php";
require_once("settings.php");
session_start();    
?>

<body>
  <h2>Login</h2>  
  <form method="post" action="infoChangeValidation.php">
    <?php echo "<p>Username: " . htmlspecialchars($_SESSION['username']) . "</p>" ?>
    <p>Password:</p>
    <input type="text" name="password" required>

    <input type="submit" value="Change">
  </form>
</body>

<?php include "Reusable/footer.php"; ?>