<?php
session_start();
include 'db.php';

$pesan = "";

// Cek jika tombol Daftar ditekan
if (isset($_POST['daftar'])) {
    $user = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT); // Enkripsi password

    // Cek apakah username sudah ada
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username = '$user'");
    if (mysqli_num_rows($cek) > 0) {
        $pesan = "<div class='error'>Username sudah dipakai!</div>";
    } else {
        $query = "INSERT INTO users (username, password) VALUES ('$user', '$pass')";
        if (mysqli_query($conn, $query)) {
            $pesan = "<div class='alert'>Registrasi berhasil! Silakan Login.</div>";
        } else {
            $pesan = "<div class='error'>Gagal mendaftar.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Akun</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Daftar Akun Baru</h2>
    <?php echo $pesan; ?>
    <form action="" method="POST">
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <input type="submit" name="daftar" value="Daftar">
    </form>
    <p><a href="index.php">Kembali ke Login</a></p>
</div>
</body>
</html>