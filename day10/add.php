<?php
include_once("config.php");
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $email = $_POST['email'];
    $sql ="insert into users(name, surname, email) values(:name, :surname, :email";
    $sqlQuery = $scan->prepare($sql);
    $sqlQuery->bindParam(":name",$name);
    $sqlQuery->bindParam(":surname",$name);
    $sqlQuery->bindParam(":email",$name);
    $sqlQuery->execute();
    echo"data saved sucsesfully";

    <a href="dashboard.php">dashboard</a>
}
?>