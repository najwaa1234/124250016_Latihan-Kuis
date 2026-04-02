<?php
session_start();
include 'config.php';

    $nama = $_POST['nama_lengkap'];
    $tanggal = $_POST['tanggal_lahir'];
    $kelompok_umur = $_POST['kelompok_umur'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $hobi = isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : '';
    $asal_daerah = $_POST['asal_daerah'];
    $alasan_bergabung = $_POST['alasan_bergabung'];

    $query ="INSERT INTO pendaftaran (nama, tanggal_lahir, kelompok_umur, jenis_kelamin, hobi, asal_daerah, alasan_bergabung) VALUES ('$nama', '$tanggal', '$kelompok_umur', '$jenis_kelamin', '$hobi', '$asal_daerah','$alasan_bergabung')";

    mysqli_query($koneksi, $query);
        $_SESSION['loged_in'] = true;
        header("Location: design.php");
        exit();
?>