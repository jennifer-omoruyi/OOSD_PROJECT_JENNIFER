<?php include "db.php";

$id = $_GET['id'];

if (isset($_POST['update'])) {

    $stmt = $db->prepare("UPDATE customer
        SET name=:name, email=:email
        WHERE customerId=:id");

    $stmt->bindValue(':name', $_POST['name']);
    $stmt->bindValue(':email', $_POST['email']);
    $stmt->bindValue(':id', $id);
    $stmt->execute();

    header("Location: customers.php");
}

$result = $db->query("SELECT * FROM customer WHERE customerId=$id");
$row = $result->fetchArray(SQLITE3_ASSOC);
?>

<h2>Edit Customer</h2>

<form method="post">
Name: <input type="text" name="name"
value="<?php echo $row['name']; ?>"><br><br>
Email: <input type="text" name="email"
value="<?php echo $row['email']; ?>"><br><br>
<button name="update">Update</button>
</form>