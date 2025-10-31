<?php
require_once "settings.php"; 

$dbconn = @mysqli_connect($host, $username, $password, $database);

if ($dbconn) {
    $query = "SELECT * FROM cars";
    $result = mysqli_query($dbconn, $query);

    if ($result) {
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Make</th><th>Model</th><th>Price</th><th>Year of Manufacture</th></tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>{$row['car_id']}</td>";
            echo "<td>{$row['make']}</td>";
            echo "<td>{$row['model']}</td>";
            echo "<td>{$row['price']}</td>";
            echo "<td>{$row['yom']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        mysqli_free_result($result);
    } else {
        echo "<p>Query failed: " . mysqli_error($dbconn) . "</p>";
    }

    mysqli_close($dbconn);
} else {
    echo "<p>Unable to connect to the database.</p>";
}
