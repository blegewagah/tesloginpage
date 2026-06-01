<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

// Hapus data berdasarkan ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $hapus = "DELETE FROM peserta WHERE id_peserta = $id";
    mysqli_query($conn, $hapus);
}

header("Location: dashboard.php");
?>