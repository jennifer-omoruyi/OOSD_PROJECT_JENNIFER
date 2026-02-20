<?php
include "db.php";
$id = $_GET['id'];

$stmt = $db->prepare("DELETE FROM Orders WHERE order_id=:id");
$stmt->bindValue(':id', $id);
$stmt->execute();

header("Location: orders.php");
?>