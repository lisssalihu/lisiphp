<?php
include_once('config.php');
$getusers = $conn->prepare("SELECT * FROM products");
$getusers->execute();
$users = $getusers->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Document</title>

	<style>
		table {
			border: 1px solid black;
		}

		tr, td, th {
			border: 1px solid black;
		}

		table, tr, td {
			border-collapse: collapse;
		}

		td {
			padding: 10px;
		}
	</style>
</head>
<body>

	<table>
		<thead>
			<tr>
				<th>ID</th>
				<th>Title</th>
				<th>Description</th>
				<th>Quantity</th>
				<th>Price</th>
				<th>Actions</th>
			</tr>
		</thead>
		<tbody>
			<?php
			foreach ($users as $product) {
				?>
				<tr>
					<td><?php echo $product['id']; ?></td>
					<td><?php echo $product['title']; ?></td>
					<td><?php echo $product['description']; ?></td>
					<td><?php echo $product['quantity']; ?></td>
					<td><?php echo $product['price']; ?></td>
					<td> 
						<a href="delete.php?id=<?php echo $product['id']; ?>">Delete</a> | 
						<a href="edit.php?id=<?php echo $product['id']; ?>">Edit</a>
					</td>
				</tr>
				<?php
			}
			?>
		</tbody>
	</table>

	<a href="addproduct.php">Add Products</a>

</body>
</html>
