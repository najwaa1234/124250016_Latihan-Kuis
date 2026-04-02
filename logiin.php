<?php
session_start();
include 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran</title>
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
        <a class="nav-link active" href="logiin.php">Daftar</a>
        <a class="nav-link" href="design.php">Design</a>
      </div>
    </div>
</div>
</nav>
  <div class="logiin">
    <h3 class="text-center mb-4">Pendaftaran Komunitas Kucing</h3>
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card p-4">
        <form method="POST" action="proses_login.php">
  <div class="row mb-3">
    <label for="inputEmail3" class="col-sm-6 col-form-label">Nama Lengkap</label>
    <div class="col-sm-6">
      <input type="text" class="form-control" name="nama_lengkap" required>
    </div> 
  </div>
  <hr>
  <div class="row mb-3">
    <label for="inputPassword3" class="col-sm-6 col-form-label">Tanggal Lahir</label>
    <div class="col-sm-6">
      <input type="date" class="form-control" name="tanggal_lahir" required>
    </div>
  </div>
  <hr>
  <div class="row mb-3">
    <label for="inputPassword3" class="col-sm-6 col-form-label">Kelompok Umur</label>
    <div class="col-sm-6">
      <select name="kelompok_umur" class="form-select" aria-label="Default select example" required>
        <option selected>Pilih Kelompok Umur</option>
        <option value="1">Anak-anak</option>
        <option value="2">Remaja</option>
        <option value="3">Dewasa</option>
      </select>
    </div>
  </div>
  <hr>
  <fieldset class="row mb-3">
    <legend class="col-form-label col-sm-6 pt-0">Jenis Kelamin</legend>
    <div class="col-sm-6">
      <div class="form-check">
        <input class="form-check-input" type="radio" name="jenis_kelamin" value="Laki-laki" required>
        <label class="form-check-label" for="gridRadios1">
          Laki-laki
        </label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="jenis_kelamin" value="Perempuan" required>
        <label class="form-check-label" for="gridRadios2">
          Perempuan
        </label>
      </div>
    </div>
    <hr class="my-2">
  </fieldset>
  <div class="row mb-3"> 
    <label for="inputEmail3" class="col-sm-6 col-form-label">Hobi</label>
    <div class="col-sm-6">
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name ="hobi[]" value ="Main game">
        <label class="form-check-label" for="Main game">
          Main game 
        </label>
      </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="hobi[]" value="Ngoding">
        <label class="form-check-label" for="Ngoding">
          Ngoding
        </label>
      </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="hobi[]" value="bermain_kucing">
        <label class="form-check-label" for="bermain_kucing">
          Bermain dengan kucing
        </label>
      </div>
    </div>
  </div>
  <hr class="my-2">
  <div class="row mb-3">
    <label for="asal_daerah" class="col-sm-6 col-form-label">Asal Daerah</label>
    <div class="col-sm-6">
      <input type="text" name="asal_daerah" class="form-control" required>
    </div> 
  </div>
  <hr>
  <div class="row mb-3">
    <label for="alasan_bergabung" class="col-sm-6 col-form-label">Alasan Ingin Bergabung</label>
    <div class="col-sm-6">
      <textarea type="text" class="form-control" name = "alasan_bergabung" rows="3" required></textarea>
    </div>
  </div>
  <hr>
  <div class="text-center">
    <button type="submit" name ="submit" class="btn btn-success">KIRIM PENDAFTARAN</button>
  </div>
</form>
</div>
  </form>
    </div>
     </div>
      </div>
        </div>
  </div>
</body>
</html>