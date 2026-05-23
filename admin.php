<?php
include 'koneksi.php';

// 1. Logika Pencarian Pasien
$keyword = "";
$condition = "";
if (isset($_GET['search'])) {
    $keyword = mysqli_real_escape_string($conn, $_GET['search']);
    $condition = " WHERE p1.nama LIKE '%$keyword%' OR p1.nik LIKE '%$keyword%' ";
}

// 2. Query Pasien
$query_str = "SELECT p1.*, 
    (SELECT COUNT(DISTINCT nik) FROM pendaftaran p2 WHERE p2.id <= (SELECT MIN(p3.id) FROM pendaftaran p3 WHERE p3.nik = p1.nik)) as nomor_pasien_unik,
    (SELECT p2.ttl FROM pendaftaran p2 WHERE p2.nik = p1.nik AND p2.ttl != '' ORDER BY p2.id ASC LIMIT 1) as ttl_otomatis,
    (SELECT p2.alamat FROM pendaftaran p2 WHERE p2.nik = p1.nik AND p2.alamat != '' ORDER BY p2.id ASC LIMIT 1) as alamat_otomatis
    FROM pendaftaran p1 
    $condition 
    ORDER BY id DESC";
$query_pasien = mysqli_query($conn, $query_str);

// 3. Query Ambil Data Layanan
$query_layanan = mysqli_query($conn, "SELECT * FROM layanan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Gigi Yoshi & Aris</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .content-section {
            display: none;
            animation: fadeIn 0.4s ease-in-out;
        }
        .content-section.active {
            display: block;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .sidebar-nav a { cursor: pointer; }
        .sidebar-nav a.active { background: #34495e; border-left: 4px solid #3498db; }
    </style>
</head>
<body>

<div class="admin-wrapper">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h3>Admin Panel</h3>
        </div>
        <nav class="sidebar-nav">
            <a onclick="showSection('dashboard')" id="menu-dashboard"><i class="fas fa-home"></i> Dashboard</a>
            <a onclick="showSection('layanan')" id="menu-layanan"><i class="fas fa-images"></i> Kelola Halaman 2</a>
            <a onclick="showSection('pasien')" id="menu-pasien"><i class="fas fa-users"></i> Daftar Pasien</a>
            <hr style="border: 0.5px solid #3e4f5f; margin: 10px 0;">
            <a href="index.php" target="_blank"><i class="fas fa-external-link-alt"></i> Lihat Website</a>
        </nav>
    </aside>

    <main class="main-content">
        
        <div id="section-dashboard" class="content-section">
            <div class="card">
                <h2>Selamat Datang, Admin</h2>
                <p>Gunakan menu di samping kiri untuk navigasi pengelolaan data.</p>
            </div>
        </div>

        <div id="section-layanan" class="content-section">
            <div class="admin-grid" style="grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="card">
                    <h3><i class="fas fa-plus-circle"></i> Tambah Layanan</h3>
                    <form action="proses_layanan.php" method="POST" enctype="multipart/form-data">
                        <label style="font-size: 13px; color: #666;">Pilih Foto Layanan:</label>
                        <input type="file" name="gambar" accept="image/*" required>
                        <input type="text" name="judul" placeholder="Judul (Contoh: Scaling Gigi)" required>
                        <textarea name="deskripsi" placeholder="Deskripsi lengkap..." rows="4" required></textarea>
                        <button type="submit" name="submit" class="btn-primary">Simpan ke Halaman 2</button>
                    </form>
                </div>

                <div class="card">
                    <h3><i class="fas fa-list"></i> Daftar Layanan Aktif</h3>
                    <div style="max-height: 500px; overflow-y: auto;">
                        <?php while($l = mysqli_fetch_assoc($query_layanan)): ?>
                        <div class="layanan-item" style="display: flex; align-items: flex-start; justify-content: space-between; padding: 10px; border-bottom: 1px solid #eee;">
                            <div style="display: flex; gap: 10px;">
                                <img src="uploads/<?= $l['gambar']; ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                <span style="font-weight: bold; font-size: 14px;"><?= $l['judul']; ?></span>
                            </div>
                            <a href="hapus_layanan.php?id=<?= $l['id']; ?>" style="color: #e74c3c;" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>

        <div id="section-pasien" class="content-section">
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h3><i class="fas fa-user-check"></i> Antrian Pasien</h3>
                    <a href="hapus_semua.php" onclick="return confirm('Hapus SEMUA data?')" style="color: red; font-size: 11px; text-decoration: none; border: 1px solid red; padding: 2px 5px; border-radius: 4px;">Hapus Semua</a>
                </div>

                <form action="admin.php" method="GET" class="search-box">
                    <input type="hidden" name="view" value="pasien"> 
                    <input type="text" name="search" placeholder="Cari Nama atau NIK..." value="<?= htmlspecialchars($keyword); ?>">
                    <button type="submit" class="btn-primary" style="width: auto; padding: 10px 20px;">Cari</button>
                    <?php if($keyword != ""): ?>
                        <a href="admin.php?view=pasien" style="padding: 10px; color: #999; text-decoration: none; font-size: 12px;">Reset</a>
                    <?php endif; ?>
                </form>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <?php while($data = mysqli_fetch_array($query_pasien)): ?>
                        <?php 
                            // 1. Variabel No RM & Nama
                            $no_rm = "RM-" . str_pad($data['nomor_pasien_unik'], 4, "0", STR_PAD_LEFT);
                            $nama_kapital = strtoupper($data['nama']);

                            // 2. Format Tanggal & Jam
                            $tgl_periksa = (!empty($data['jadwal']) && $data['jadwal'] != '0000-00-00 00:00:00') ? date('d-m-Y', strtotime($data['jadwal'])) : "[Belum diatur]";
                            $jam_periksa = (!empty($data['jadwal']) && $data['jadwal'] != '0000-00-00 00:00:00') ? date('H:i', strtotime($data['jadwal'])) : "[Belum diatur]";

                            // 3. Logika List Jam Praktek (Multi-line)
                            $list_jam_praktek = "\n- Sabtu & Minggu: 09.00 - 11.00"
                                              . "\n- Senin - Jumat: 18.00 - 21.00"
                                              . "\n- Sesuai Perjanjian";

                            // 4. Konstruksi Pesan Sesuai Format Baru
                            $pesan = "Selamat Pagi Bpk/Ibu, kami informasikan pemeriksaan gigi untuk tanggal $tgl_periksa pukul $jam_periksa\n\n";
                            $pesan .= "DENGAN RINCIAN SEBAGAI BERIKUT:\n\n";
                            $pesan .= "No. RM : $no_rm\n";
                            $pesan .= "Nama Pasien : $nama_kapital\n";
                            $pesan .= "Keluhan : {$data['keluhan']}\n";
                            $pesan .= "Dokter : {$data['dokter']}\n";
                            $pesan .= "Jam Praktek : $list_jam_praktek\n\n";
                            $pesan .= "Nomor Antrian : {$data['id']}\n\n";
                            $pesan .= "Konsultasi bisa chat via whatsapp:\n";
                            $pesan .= "- Drg Yoshihayu R : https://wa.me/6285229771906\n";
                            $pesan .= "- Drg Aris Widianto : https://wa.me/6282325709698\n\n";
                            $pesan .= "Lokasi Praktek Dokter Gigi Yoshi & Aris:\n";
                            $pesan .= "https://maps.app.goo.gl/6XX6xYpkSsxW7PpV6\n\n";
                            $pesan .= "TERIMA KASIH PRAKTEK DOKTER GIGI YOSHI & ARIS";

                            // 5. Link WA Final
                            $wa_link = preg_replace('/[^0-9]/', '', $data['whatsapp']);
                            if(substr($wa_link, 0, 1) === '0') $wa_link = '62' . substr($wa_link, 1);
                            $wa_final_link = "https://wa.me/$wa_link?text=" . urlencode($pesan);
                        ?>
                        <div class="card" style="border-left: 5px solid #486E7E; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-radius: 8px; padding: 15px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 10px;">
                                <strong style="color: #486E7E; font-size: 17px;"><?= $nama_kapital ?></strong>
                                <span style="background: #f0f0f0; padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: bold; color: #333; border: 1px solid #ddd;"><?= $no_rm ?></span>
                            </div>

                            <div style="margin-bottom: 8px; font-size: 16px; color: #000; font-weight: bold; display: flex; align-items: center;">
                                <i class="fas fa-calendar-check" style="width: 25px; color: #000;"></i> 
                                Periksa: <?= (!empty($data['jadwal']) && $data['jadwal'] != '0000-00-00 00:00:00') ? date('d-m-Y | H:i', strtotime($data['jadwal'])) : "<span style='color:red; font-weight:normal;'>Belum Atur Jadwal</span>" ?>
                            </div>

                            <div style="margin-bottom: 8px; font-size: 16px; color: #000; font-weight: bold; display: flex; align-items: center;">
                                <i class="fas fa-venus-mars" style="width: 25px; color: #000;"></i> 
                                Jenis Kelamin: <?= htmlspecialchars($data['jenis_kelamin'] ?? '-') ?>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr; gap: 6px;">
                                <ul style="list-style: none; padding: 0; font-size: 13px; color: #444; margin: 0; line-height: 1.6;">
                                    <li style="color: #e67e22; font-weight: bold; margin-bottom: 4px;">
                                        <i class="fas fa-user-tag" style="width: 22px;"></i> Status: Pasien <?= htmlspecialchars($data['kategori']) ?>
                                    </li>
                                    
                                    <li><i class="fas fa-hashtag" style="width: 22px; color: #3498db;"></i> <b>Antrian:</b> <?= $data['id'] ?></li>
                                    <li><i class="fas fa-id-card" style="width: 22px; color: #3498db;"></i> <b>NIK:</b> <?= htmlspecialchars($data['nik']) ?></li>
                                    <li><i class="fab fa-whatsapp" style="width: 22px; color: #27ae60;"></i> <b>WhatsApp:</b> <?= htmlspecialchars($data['whatsapp']) ?></li>

                                    <li><i class="fas fa-birthday-cake" style="width: 22px; color: #9b59b6;"></i> <b>TTL:</b> 
                                        <?= htmlspecialchars(!empty($data['ttl']) ? $data['ttl'] : ($data['ttl_otomatis'] ?? '-')) ?>
                                    </li>
                                    <li><i class="fas fa-map-marked-alt" style="width: 22px; color: #e74c3c;"></i> <b>Alamat:</b> 
                                        <?= htmlspecialchars(!empty($data['alamat']) ? $data['alamat'] : ($data['alamat_otomatis'] ?? '-')) ?>
                                    </li>
                                    
                                    <li><i class="fas fa-user-md" style="width: 22px; color: #2c3e50;"></i> <b>Dokter:</b> <span style="color: #2c3e50; font-weight: bold;"><?= $data['dokter'] ?></span></li>
                                    
                                    <li style="margin-top: 10px; background: #fff9e6; padding: 12px; border: 1px solid #f39c12; border-radius: 6px;">
                                        <i class="fas fa-notes-medical" style="width: 22px; color: #f39c12;"></i> <b>Keluhan Pasien:</b><br>
                                        <span style="color: #333; display: block; margin-top: 5px; font-style: italic;">"<?= nl2br(htmlspecialchars($data['keluhan'])) ?>"</span>
                                    </li>
                                </ul>
                            </div>

                            <div style="margin-top: 15px;">
                                <a href="<?= $wa_final_link ?>" target="_blank" style="background: #25D366; color: white; padding: 12px; border-radius: 8px; text-decoration: none; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: bold;">
                                    <i class="fab fa-whatsapp" style="font-size: 20px; margin-right: 10px;"></i> Kirim Notifikasi WA
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>

    </main>
</div>

<script>
    function showSection(sectionId) {
        // Sembunyikan semua section
        const sections = document.querySelectorAll('.content-section');
        sections.forEach(s => s.classList.remove('active'));

        // Nonaktifkan semua menu sidebar
        const menus = document.querySelectorAll('.sidebar-nav a');
        menus.forEach(m => m.classList.remove('active'));

        // Tampilkan yang dipilih
        document.getElementById('section-' + sectionId).classList.add('active');
        const activeBtn = document.getElementById('menu-' + sectionId);
        if(activeBtn) activeBtn.classList.add('active');
        
        // Update URL tanpa reload
        const url = new URL(window.location);
        url.searchParams.set('view', sectionId);
        window.history.pushState({}, '', url);
    }

    // Load section sesuai parameter URL
    window.onload = function() {
        const urlParams = new URLSearchParams(window.location.search);
        const currentView = urlParams.get('view') || 'dashboard';
        showSection(currentView);
    }
</script>

</body>
</html>