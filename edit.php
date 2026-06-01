<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

// Ambil data berdasarkan ID
$id = $_GET['id'];
$query = "SELECT * FROM peserta WHERE id_peserta = $id";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// Jika tombol Update ditekan
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $asal = $_POST['asal_institusi'];
    $email = $_POST['email'];
    $hp = $_POST['no_hp'];

    $update = "UPDATE peserta SET nama='$nama', asal_institusi='$asal', email='$email', no_hp='$hp' WHERE id_peserta=$id";
    mysqli_query($conn, $update);
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Peserta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Edit Data Peserta</h2>
    <form action="" method="POST">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" value="<?php echo $data['nama']; ?>" required>
        <label>Asal Institusi</label>
        <input type="text" name="asal_institusi" value="<?php echo $data['asal_institusi']; ?>" required>
        <label>Email</label>
        <input type="text" name="email" value="<?php echo $data['email']; ?>" required>
        <label>No HP</label>
        <input type="text" name="no_hp" value="<?php echo $data['no_hp']; ?>" required>
        <input type="submit" name="update" value="Update Data">
        <a href="dashboard.php" class="btn" style="background:grey;">Batal</a>
    </form>
</div>
</body>
</html>