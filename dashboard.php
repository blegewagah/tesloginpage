<?php
session_start();
include 'db.php';

// Proteksi halaman: kalau belum login, tendang ke login
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

// Ambil data peserta
$query = "SELECT * FROM peserta";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Peserta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="nav">
        <span>Halo, <b><?php echo $_SESSION['user']; ?></b></span>
        <a href="logout.php" class="btn" style="background:red;">Logout</a>
    </div>
    <h2>Data Peserta Seminar</h2>
    <a href="tambah.php" class="btn">+ Tambah Peserta Baru</a>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Asal Institusi</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $row['nama']; ?></td>
                <td><?php echo $row['asal_institusi']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['no_hp']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $row['id_peserta']; ?>" class="btn" style="padding:5px;">Edit</a> | 
                    <a href="hapus.php?id=<?php echo $row['id_peserta']; ?>" class="btn" style="background:red; padding:5px;" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>