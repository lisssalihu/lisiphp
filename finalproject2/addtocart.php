<?php
session_start();
include('db/db_connect.php');
$user_id = 1; // for simplicity

$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];

$stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
$stmt->bind_param("iii", $user_id, $product_id, $quantity);
$stmt->execute();
header("Location: cart.php");
?>
