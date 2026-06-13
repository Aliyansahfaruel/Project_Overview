<?php
include 'config.php';

// Simpan Data
if (isset($_POST['simpan'])) {
    $nama     = $_POST['nama_projek'];
    $kategori = $_POST['kategori'];
    $status   = $_POST['status'];

    $query = "INSERT INTO projects (nama_projek, kategori, status) VALUES ('$nama', '$kategori', '$status')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
    }
}

// Hapus Data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM projects WHERE id = $id");
    header("Location: index.php");
}
?>