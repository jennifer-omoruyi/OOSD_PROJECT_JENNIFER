<?php include "db.php";

if (isset($_POST['save'])) {

    $stmt = $db->prepare("INSERT INTO restaurants
        (name,location)
        VALUES (:name,:location)");

    $stmt->bindValue(':name', $_POST['name']);
    $stmt->bindValue(':location', $_POST['location']);
    $stmt->execute();

    header("Location: restaurants.php");
}
?>

<h2>Add Restaurant</h2>

<form method="post">
Name: <input type="text" name="name"><br><br>
Location: <input type="text" name="location"><br><br>
<button name="save">Save</button>
</form>