<?php include "db.php"; ?>

<h2>Restaurants</h2>
<a href="add_restaurant.php">Add Restaurant</a><br><br>

<table border="1">
<tr><th>ID</th><th>Name</th><th>Location</th></tr>

<?php
$result = $db->query("SELECT * FROM Restaurants");

while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    echo "<tr>
        <td>".$row['restaurantId']."</td>
        <td>".$row['name']."</td>
        <td>".$row['location']."</td>
    </tr>";
}
?>
</table>