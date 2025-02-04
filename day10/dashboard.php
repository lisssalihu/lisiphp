<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php

include_once("config.php");
$sql= "SELECT * FROM users";
$getUsers = $conn->prepare($sql);
$getUsers->execute();
$users=$getusers->fetchAll();

?>

<table>
    <thead>
        <tr>
            <th>id</th>
            <th>name</th>
            <th>surname</th>
            <th>email</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($users as $user): {?>
            <tr>
                <td><?php $user['id']; ?></td>
                <td><?php $user['name']; ?></td>
                <td><?php $user['surname']; ?></td>
                <td><?php $user['email']; ?></td>
            </tr>
        <?php } ?>
         
    </tbody>
</table>


<a href="add.php">add.user</a>
</body>
</html>