<?php
include_once ('config.php');

if(isset($_POST['submit']))
{
    $username=$_POST['username'];
    $name=$_POST['name'];
    $surname=$_POST['surname'];
    $email=$_POST['email'];
    $password=$_POST['password'];

    if (empty($name) || empty($surname) || empty($username) || empty($email) || empty($password)) {
        echo "You need to fill all fields";
    } else {
    $sql="INSERT INTO users (username,email,name,surname,password) VALUES (:username,:email,:name,:surname,:password)";
    
    $insertSQL=$conn->prepare($sql);
    $insertSQL->bindParam(':username',$username);
    $insertSQL->bindParam(':email',$email);
    $insertSQL->bindParam(':name',$name);
    $insertSQL->bindParam(':surname',$surname);
    $insertSQL->bindParam(':password',$password);
    
    $insertSQL->execute();

    echo "the user has been added sucsessfully";

    echo "<br>";

    echo "<a href='dashboard.php'>Dashboard</a>";

    }
}
?>