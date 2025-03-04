<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Document</title>

	<style>
		
		table
		{
			border: 1px solid black;
		}

		tr,td,th
		{
			border: 1px solid black;
			
		}
		table,tr,td
		{
			border-collapse: collapse;
		}
		td
		{
			padding: 10px;
		}

	</style>
</head>
<body>

		<?php
		include_once ('config.php');
		$getUsers=$conn->prepare("SELECT * FROM users");
		$getUsers->execute();
		$users=$getUsers->fetchAll();
		?>
	
	 


	 <table>
		<thead>
			
			<tr>
				<th>ID</th>
				<th>Username</th>
				<th>Name</th>
				<th>Surname</th>
				<th>Email</th>
				<th>Update</th>
			</tr>
	</thead>

	<?php

		foreach ($users as $user) {
			?>
			<tr>
				<td><?php echo $user['id']; ?></td>
				<td><?php echo $user['username']; ?></td>
				<td><?php echo $user['name']; ?></td>
				<td><?php echo $user['surname']; ?></td>
				<td><?php echo $user['email']; ?></td>
				<td> <?= "<a href='delete.php?id=$user[id]'>Delete</a> | <a href='edit.php?id=$user[id]'>Edit</a>" ?> </td>
			</tr>
			<?php
		}
	?>

-
	


	 </table>

	 <a href="index.php">Add User</a>
	
</body>
</html>