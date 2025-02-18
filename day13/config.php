<?php

$user "root";
$pass = "";
$db = "dbb";
$server = "localhost";

try {
    $conn = new PDO("mysql:host=localhost;dbname=$db", $user, $pass, $server);
   
} catch (PDOException $e) {
    echo "error: " . $e->getMessage();
}

?>