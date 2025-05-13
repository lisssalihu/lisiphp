<?php
$conn = new mysql("localhost", "root", "", "boxpro");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
