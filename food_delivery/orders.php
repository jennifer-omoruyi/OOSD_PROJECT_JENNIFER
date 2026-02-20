<?php include "db.php"; ?>

<h2>Orders</h2>
<a href="add_order.php">Place Order</a><br><br>

<table border="1">
<tr>
<th>ID</th>
<th>Customer</th>
<th>Restaurant</th>
<th>Total (€)</th>
<th>Action</th>
</tr>

<?php
$result = $db->query("
SELECT orders.orderId,
       customer.name AS Customer,
       restaurants.name AS Restaurant,
       orders.totalAmount
FROM orders
INNER JOIN customer
ON orders.customerId = customer.customerId
INNER JOIN restaurants
ON orders.restaurantId = restaurants.restaurantId
");

while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    echo "<tr>
        <td>".$row['orderId']."</td>
        <td>".$row['Customer']."</td>
        <td>".$row['Restaurant']."</td>
        <td>".$row['totalAmount']."</td>
        <td><a href='delete_order.php?id=".$row['orderId']."'>Delete</a></td>
    </tr>";
}
?>
</table>