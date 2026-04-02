<?php
session_start();

if (!isset($_SESSION['loged_in']) || $_SESSION['loged_in'] !== true){
  header('Location: logiin.php');
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Design</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="ubah.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Komunitas Kucing</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-link" aria-current="page" href="index.php">Home</a>
        <a class="nav-link" href="logiin.php">Daftar</a>
        <a class="nav-link active" href="design.php">Design</a>
      </div>
    </div>
</div>
</nav>
<div class="penutup">
    <h2>Design Laboratory</h2>
</div>
<div class="judul">
  <h6>Image Effects</h6>
</div>
<div class="gambar-kucing">
    <img src="kucings.jpg" alt="kucing">
</div>
</body>
</html>