<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Cari dulu nama file gambarnya di database
    $cari_gambar = mysqli_query($conn, "SELECT gambar FROM layanan WHERE id = '$id'");
    $data = mysqli_fetch_assoc($cari_gambar);
    $nama_file = $data['gambar'];

    // 2. Hapus file fisik dari folder uploads
    if (file_exists("uploads/" . $nama_file)) {
        unlink("uploads/" . $nama_file);
    }

    // 3. Hapus data dari database
    $query = mysqli_query($conn, "DELETE FROM layanan WHERE id = '$id'");

    if ($query) {
        echo "<script>alert('Layanan Berhasil Dihapus!'); window.location='admin.php';</script>";
    } else {
        echo "Gagal menghapus data.";
    }
}
?>