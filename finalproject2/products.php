<?php
include('db/db_connect.php');
$result = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head>
    <title>BoxPro - Products</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
<h1>Boxing Gear</h1>
<div class="product-list">
<?php while($row = $result->fetch_assoc()): ?>
    <div class="product">
        <img src="images/<?= $row['image'] ?>" alt="<?= $row['name'] ?>">
        <h3><?= $row['name'] ?></h3>
        <p>$<?= $row['price'] ?></p>
        <form method="post" action="add_to_cart.php">
            <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
            <input type="number" name="quantity" value="1" min="1">
            <button type="submit">Add to Cart</button>
        </form>
    </div>
<?php endwhile; ?>
</div>
</body>
</html>
