<?php
include 'koneksi.php';

// Perintah SQL untuk mengosongkan seluruh isi tabel
$sql = "TRUNCATE TABLE pendaftaran";

if (mysqli_query($conn, $sql)) {
    echo "<script>
            alert('Semua data berhasil dihapus!');
            window.location.href='admin.php';
          </script>";
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>