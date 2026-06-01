<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $asal = $_POST['asal_institusi'];
    $email = $_POST['email'];
    $hp = $_POST['no_hp'];

    $query = "INSERT INTO peserta (nama, asal_institusi, email, no_hp) VALUES ('$nama', '$asal', '$email', '$hp')";
    mysqli_query($conn, $query);
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Peserta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Tambah Peserta Seminar</h2>
    <form action="" method="POST">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" required>
        <label>Asal Institusi</label>
        <input type="text" name="asal_institusi" required>
        <label>Email</label>
        <input type="text" name="email" required>
        <label>No HP</label>
        <input type="text" name="no_hp" required>
        <input type="submit" name="simpan" value="Simpan Data">
        <a href="dashboard.php" class="btn" style="background:grey;">Batal</a>
    </form>
</div>
</body>
</html>