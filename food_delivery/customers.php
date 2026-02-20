<?php include "db.php"; ?>
<h2>Customers</h2>
<a href="add_customer.php">Add Customer</a><br><br>

<table border="1">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Actions</th>
</tr>

<?php
$result = $db->query("SELECT * FROM customer");

while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    echo "<tr>";
    echo "<td>".$row['customerId']."</td>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['email']."</td>";
    echo "<td>
        <a href='edit_customer.php?id=".$row['customerId']."'>Edit</a> |
        <a href='delete_customer.php?id=".$row['customerId']."'>Delete</a>
    </td>";
    echo "</tr>";
}
?>
</table>
