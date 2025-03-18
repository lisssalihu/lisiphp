<?php

session_start();

include_once('config.php');
$id=$_get['id'];
$_SESSION['movie_id']=$id;

$sql="SELECT * FROM movies WHERE id=:id";
$selectMovies=$conn->prepare($sql);
$selectMovies->bindParam(':id', $id);
$selectMovies->execute();
$movie_data=$selectMovies->fetch();


?>