<?php

$server = "localhost";
$username = "root";
$password = "";
$dbname = "db1";


try{
    $scan = new PDO("mysql:host=$server;dbname=$dbname", $username,$password);
    echo"user is added";
}catch(PDOExpetion $e){
    echo"something went wrong";

}

?>