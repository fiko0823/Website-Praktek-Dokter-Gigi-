<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Pengaman agar tidak error jika ada tanda petik (')
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    // Proses Gambar
    $nama_gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    $nama_baru = time() . "_" . $nama_gambar; 

    // Buat folder jika belum ada
    if (!is_dir('uploads')) mkdir('uploads', 0777, true);
    
    if (move_uploaded_file($tmp_name, "uploads/" . $nama_baru)) {
        $query = "INSERT INTO layanan (judul, deskripsi, gambar) VALUES ('$judul', '$deskripsi', '$nama_baru')";
        if(mysqli_query($conn, $query)) {
            header("Location: admin.php?status=sukses");
        } else {
            echo "Gagal simpan ke database: " . mysqli_error($conn);
        }
    } else {
        echo "Gagal upload file ke folder uploads.";
    }
}
?>