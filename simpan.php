<?php
// 1. Koneksi
include 'koneksi.php';

// 2. Cek apakah ada data yang dikirim via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. Tangkap data & bersihkan dari karakter berbahaya (Sanitasi)
    $nama            = mysqli_real_escape_string($conn, $_POST['nama']);
    $whatsapp        = mysqli_real_escape_string($conn, $_POST['whatsapp']);
    $kategori_pasien = mysqli_real_escape_string($conn, $_POST['kategori_pasien']);
    $jenis_kelamin   = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']); 
    $keluhan         = mysqli_real_escape_string($conn, $_POST['keluhan']);
    $dokter          = mysqli_real_escape_string($conn, $_POST['dokter']);

    // Gabungkan Tanggal & Waktu
    $tanggal         = mysqli_real_escape_string($conn, $_POST['tanggal']); 
    $waktu           = mysqli_real_escape_string($conn, $_POST['waktu']);
    $jadwal          = $tanggal . " " . $waktu; 

    // Logika Pasien Baru (NIK, TTL, Alamat) - Menggunakan null coalescing operator
    $nik    = mysqli_real_escape_string($conn, $_POST['nik'] ?? "");
    $ttl    = mysqli_real_escape_string($conn, $_POST['ttl'] ?? "");
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat'] ?? "");

    // 4. Query Insert
    $sql = "INSERT INTO pendaftaran (nama, whatsapp, kategori, jenis_kelamin, nik, ttl, alamat, keluhan, dokter, jadwal) 
            VALUES ('$nama', '$whatsapp', '$kategori_pasien', '$jenis_kelamin', '$nik', '$ttl', '$alamat', '$keluhan', '$dokter', '$jadwal')";

    // 5. Eksekusi
    if (mysqli_query($conn, $sql)) {
        // Berhasil: arahkan ke index.php
        header("Location: index.php?success=1");
        exit(); 
    } else {
        // Gagal: tampilkan error untuk debugging
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }

} else {
    // Jika seseorang mencoba akses simpan.php langsung tanpa form, tendang balik ke index
    header("Location: index.php");
    exit();
}

mysqli_close($conn);
?>