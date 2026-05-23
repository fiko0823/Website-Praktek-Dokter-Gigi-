<?php
include 'koneksi.php';

if (isset($_POST['nik'])) {
    $nik = mysqli_real_escape_string($conn, $_POST['nik']);
    // Mencari apakah NIK sudah pernah terdaftar sebelumnya
    $query = mysqli_query($conn, "SELECT id FROM pendaftaran WHERE nik = '$nik' LIMIT 1");
    
    if (mysqli_num_rows($query) > 0) {
        echo "terdaftar";
    } else {
        echo "tidak_terdaftar";
    }
}
?>