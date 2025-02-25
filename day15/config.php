<?php

$user ="root";
$pass = "";
$db = "login_db";
$server = "localhost";

try {
    $conn = new PDO("mysql:host=$server;dbname=$db", $user, $pass);
   
} catch (PDOException $e) {
    echo "error: " . $e->getMessage();
}

?>