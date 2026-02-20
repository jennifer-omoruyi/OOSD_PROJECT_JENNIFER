<?php include "db.php";

if (isset($_POST['save'])) {

    $stmt = $db->prepare("INSERT INTO orders
        (customerId,restaurantId,totalAmount,orderDate)
        VALUES (:c,:r,:t,date('now'))");

    $stmt->bindValue(':c', $_POST['customerId']);
    $stmt->bindValue(':r', $_POST['restaurantId']);
    $stmt->bindValue(':t', $_POST['totalAmount']);
    $stmt->execute();

    header("Location: orders.php");
}
?>

<h2>Place Order</h2>

<form method="post">
Customer ID: <input type="number" name="customerId"><br><br>
Restaurant ID: <input type="number" name="restaurantId"><br><br>
Total Amount: <input type="number" step="0.01" name="totalAmount"><br><br>
<button name="save">Place Order</button>
</form>