<?php
 include_once ("config.php");
    
 $id = $_GET['id'];

    $sql = "DELETE FROM `users` WHERE id = :id";

    $get = $conn->prepare($sql);
    
    $get->bindParam(':id', $id);


    $get->execute();

    header('Location: dashboard.php');
?>