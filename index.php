<?php
session_start();
include "Reusable/header.php";
require_once("settings.php");
?>

<body>
    <h1>Welcome to my website!</h1>
    <?php
    if (isset($_SESSION['username'])) {
        echo "<p>Username: " . htmlspecialchars($_SESSION['username']) . "</p>";

        echo '
        <form action="index.php" method="post">
            <button name="logout">Log out</button>
        </form>

        <form action="infoChange.php" method="post">
            <button name="logout">Change Info</button>
        </form>
        ';
        if (isset($_POST['logout'])) {
            session_unset();
            session_destroy();
            header("Location: logout.php");
        }
    } else {
        echo "<p>Please <a href='login.php'>login</a> to access more features.</p>";
        echo "<p>Doesn't have an account? <a href='signup.php'>Sign up</a> now! </p>";
    } ?>
</body>

<?php include "Reusable/footer.php"; ?>
