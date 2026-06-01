<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "crud_seminar";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
?>