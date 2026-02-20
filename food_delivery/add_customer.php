<?php include "db.php";

if (isset($_POST['save'])) {

    $stmt = $db->prepare("INSERT INTO customer
        (name,email,phone,address)
        VALUES (:name,:email,:phone,:address)");

    $stmt->bindValue(':name', $_POST['name']);
    $stmt->bindValue(':email', $_POST['email']);
    $stmt->bindValue(':phone', $_POST['phone']);
    $stmt->bindValue(':address', $_POST['address']);
    $stmt->execute();

    header("Location: customers.php");
}
?>

<h2>Add Customer</h2>

<form method="post">
Name: <input type="text" name="name"><br><br>
Email: <input type="text" name="email"><br><br>
Phone: <input type="text" name="phone"><br><br>
Address: <input type="text" name="address"><br><br>
<button name="save">Save</button>
</form>