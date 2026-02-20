<?php
include "db.php";
$id = $_GET['id'];

$stmt = $db->prepare("DELETE FROM customer WHERE customerId=:id");
$stmt->bindValue(':id', $id);
$stmt->execute();

header("Location: customers.php");
?>