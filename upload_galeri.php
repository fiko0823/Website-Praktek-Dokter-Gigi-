<?php
include 'koneksi.php';

if(isset($_POST['submit'])){
    $judul = $_POST['judul'];
    $nama_file = $_FILES['foto']['name'];
    $tmp_file = $_FILES['foto']['tmp_name'];
    
    // Tentukan lokasi penyimpanan
    $path = "uploads/" . $nama_file;

    // Pastikan folder 'uploads' sudah ada
    if(!is_dir("uploads")) mkdir("uploads");

    if(move_uploaded_file($tmp_file, $path)){
        $query = "INSERT INTO galeri (gambar, judul) VALUES ('$nama_file', '$judul')";
        if(mysqli_query($conn, $query)){
            echo "<script>alert('Foto berhasil diunggah!'); window.location.href='admin.php';</script>";
        }
    }
}
?>