<?php
session_start();
include('db/db_connect.php');
$user_id = 1;
$query = "
SELECT p.name, p.price, c.quantity
FROM cart c
JOIN products p ON c.product_id = p.id
WHERE c.user_id = $user_id
";
$result = $conn->query($query);
$total = 0;
?>
<h2>Your Cart</h2>
<table>
    <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th></tr>
    <?php while($row = $result->fetch_assoc()): ?>
        <?php $subtotal = $row['price'] * $row['quantity']; $total += $subtotal; ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td>$<?= $row['price'] ?></td>
            <td><?= $row['quantity'] ?></td>
            <td>$<?= $subtotal ?></td>
        </tr>
    <?php endwhile; ?>
</table>
<h3>Total: $<?= $total ?></h3>
