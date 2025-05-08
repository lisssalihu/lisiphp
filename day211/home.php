<?php
include_once('config.php');

$sql = "SELECT * FROM movies";
$selectMovies = $conn->prepare($sql);
$selectMovies->execute();
$movies_data = $selectMovies->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>

<header>
  <div class="collapse bg-dark" id="navbarHeader">
    <div class="container">
      <div class="row">
        <div class="col-sm-8 col-md-7 py-4">
          <h4 class="text-white">About</h4>
          <p class="text-muted">Add some information about the album below, the author, or any other background context...</p>
        </div>
        <div class="col-sm-4 offset-md-1 py-4">
          <h4 class="text-white">Contact</h4>
          <ul class="list-unstyled">
            <li><a href="#" class="text-white">Follow on Twitter</a></li>
            <li><a href="#" class="text-white">Like on Facebook</a></li>
            <li><a href="#" class="text-white">Email me</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <div class="navbar navbar-dark bg-dark shadow-sm">
    <div class="container">
      <a href="#" class="navbar-brand d-flex align-items-center">
        <strong>Album</strong>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarHeader" aria-controls="navbarHeader" aria-expanded="false" aria-label="Toggle navigation">
        <a href="dashboard.php"><span class="navbar-toggler-icon"></span></a>
      </button>
    </div>
  </div>
</header>

<section class="py-5 text-center container">
  <div class="row py-lg-5">
    <div class="col-lg-6 col-md-8 mx-auto">
      <h1 class="fw-light">Album example</h1>
      <p class="lead text-muted">Something short and leading about the collection below...</p>
    </div>
  </div>
</section>

<div class="album py-5 bg-light">
  <div class="container">
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
      <?php 
      foreach($movies_data as $moviedata) {
      ?>
      <div class="col">
        <div class="card shadow-sm">
          <img src="movie_images/<?php echo $moviedata['image']; ?>" height="350">
          <div class="card-body">
            <h4><?php echo $moviedata['movie_name']; ?></h4>
            <p class="card-text"><?php echo $moviedata['movie_desc']; ?></p>
            <div class="d-flex justify-content-between align-items-center">
              <div class="btn-group">
                <a href="details.php?id=<?php echo $moviedata['id']; ?>" class="btn btn-sm btn-outline-secondary">View</a>
                <a href="edit.php?id=<?php echo $moviedata['id']; ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
              </div>
              <small class="text-muted">Rating: <?php echo $moviedata['movie_rating']; ?></small>
              <small class="text-muted">Released: <?php echo $moviedata['release_date']; ?></small>
            </div>
          </div>
        </div>
      </div>
      <?php } ?>
    </div>
  </div>
</div>

</body>
</html>
