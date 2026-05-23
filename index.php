<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praktik Dokter Gigi - Yoshi & Aris</title>
    <link rel="stylesheet" href="style2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <div class="header-wrapper">
        <header class="header">
            <div class="logo-area">
                <span class="brand-name">
                    Praktek Dokter Gigi <br> 
                    Yoshi & Aris
                </span>
            </div>
            <nav class="navbar" id="main-nav">
                <div class="nav-indicator"></div> 
                
                <a href="#page-1" class="nav-link active">Menu Utama</a>
                <a href="#page-2" class="nav-link">Pengalaman</a>
                <a href="#page-3" class="nav-link">Tips</a>
                <a href="#page-5" class="nav-link">Pelayanan & Pendaftaran</a>
            </nav>
        </header>
    </div>

    <main class="snap-container">
        <section id="page-1" class="page hero-wrapper"> <div class="hero-card"> <div class="hero-content">
                    <h2 class="title-main">PRAKTEK DOKTER GIGI</h2>
                    <h3 class="title-name">drg. Yoshihayu Reskiasih</h3>
                    <h3 class="title-name">drg. Aris Widiyanto</h3>
                    <p class="location">
                        Jalan Pakel Baru Utara, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta.
                    </p>
                    <a href="https://maps.app.goo.gl/5XHoWVUmdS8PEbiZ9" target="_blank" class="map-link">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/a/aa/Google_Maps_icon_%282020%29.svg" alt="Gmaps" class="map-icon"></a>
                </div>
            </div>
        </section>

       <section id="page-2" class="page">
            <div class="experience-container">
                <div class="grid-wrapper">
                    
                    <button class="nav-arrow left-arrow" onclick="scrollGrid('left')">
                        <i class="fas fa-chevron-left"></i>
                    </button>

                    <div class="slider-container" id="experienceSlider">
                        <div class="slider-track">
                            <?php
                            include 'koneksi.php';

                            // 1. Ambil data dari tabel layanan
                            $query_layanan = mysqli_query($conn, "SELECT * FROM layanan ORDER BY id ASC");
                            $data_db = mysqli_fetch_all($query_layanan, MYSQLI_ASSOC);

                            // 2. Kunci jumlah slot (12 kotak)
                            $total_slot = 12;
                            $list_kartu = [];

                            // 3. Proses pengisian slot
                            for ($i = 0; $i < $total_slot; $i++) {
                                if (isset($data_db[$i])) {
                                    $item = $data_db[$i];
                                    // REVISI: Menambahkan data-img agar gambar bisa pindah ke modal
                                    $isi_slot = '
                                        <div class="exp-card" 
                                            onclick="openModal(this)" 
                                            data-title="'.htmlspecialchars($item['judul']).'" 
                                            data-desc="'.htmlspecialchars($item['deskripsi']).'"
                                            data-img="uploads/'.$item['gambar'].'" 
                                            style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url(\'uploads/'.$item['gambar'].'\'); 
                                                    background-size: cover; 
                                                    background-position: center; 
                                                    color: white; 
                                                    display: flex; 
                                                    align-items: center; 
                                                    justify-content: center; 
                                                    text-align: center; 
                                                    font-weight: bold;
                                                    cursor: pointer;">
                                            <span style="position: relative; z-index: 2; padding: 10px;">'.htmlspecialchars($item['judul']).'</span>
                                        </div>';
                                } else {
                                    $nomor = $i + 1;
                                    $isi_slot = '
                                        <div class="exp-card" style="background: #ffffff; display: flex; align-items: center; justify-content: center; color: #ccc; border: 1px solid #ddd; font-size: 2rem; font-weight: bold;">
                                            '.$nomor.'
                                        </div>';
                                }
                                $list_kartu[] = $isi_slot;
                            }

                            // 4. Pecah menjadi 2 halaman grid
                            $halaman_slider = array_chunk($list_kartu, 6);

                            foreach ($halaman_slider as $grid): ?>
                                <div class="experience-grid">
                                    <?php 
                                    foreach ($grid as $html_kartu) {
                                        echo $html_kartu;
                                    }
                                    ?>
                                </div>
                            <?php endforeach; ?>

                        </div>
                    </div>

                    <button class="nav-arrow right-arrow" onclick="scrollGrid('right')">
                        <i class="fas fa-chevron-right"></i>
                    </button>

                </div>
            </div>
        </section>

        <section id="page-3" class="page">
            <div class="main-slider-container">
                <button class="nav-btn main-nav prev" onclick="moveSlide('main-track', -1)">
                    <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"></polyline></svg>
                </button>

                <div class="tips-container">
                    <div class="main-track" id="main-track">
                        
                        <div class="main-slide">
                            <div class="tips-section">
                                <div class="tips-header"><h2>Cara Menyikat Gigi yang Baik dan Benar</h2></div>
                                <div class="slider-wrapper">
                                    <button class="nav-btn prev" onclick="moveSlide('track1', -1)">
                                        <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"></polyline></svg>
                                    </button>
                                    <div class="slider-overflow">
                                        <div class="tips-track" id="track1">
                                            <div class="tips-grid">
                                                <div class="tips-card" onclick="openModal(this)" data-title="Durasi" data-desc="Sikat minimal 2 menit."><div class="image-box">(Gbr 1)</div><p class="tips-label">Sikat 2 Menit</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Sudut" data-desc="Sudut 45 derajat."><div class="image-box">(Gbr 2)</div><p class="tips-label">Sudut 45 Derajat</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Tekanan" data-desc="Tekanan lembut."><div class="image-box">(Gbr 3)</div><p class="tips-label">Tekanan Lembut</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Bagian" data-desc="Sikat bagian dalam."><div class="image-box">(Gbr 4)</div><p class="tips-label">Sikat Bagian Dalam</p></div>
                                            </div>
                                            <div class="tips-grid">
                                                <div class="tips-card" onclick="openModal(this)" data-title="Gerakan" data-desc="Gerakan memutar."><div class="image-box">(Gbr 5)</div><p class="tips-label">Gerakan Memutar</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Gusi" data-desc="Bersihkan area gusi."><div class="image-box">(Gbr 6)</div><p class="tips-label">Area Gusi</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Waktu" data-desc="Pagi dan malam."><div class="image-box">(Gbr 7)</div><p class="tips-label">Waktu Sikat</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Ganti" data-desc="Ganti sikat 3 bulan."><div class="image-box">(Gbr 8)</div><p class="tips-label">Ganti Sikat</p></div>
                                            </div>
                                        </div>
                                    </div>
                                    <button class="nav-btn next" onclick="moveSlide('track1', 1)">
                                        <svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                    </button>
                                </div>
                            </div>

                            <div class="tips-section">
                                <div class="tips-header"><h2>Merawat Gigi Berlubang</h2></div>
                                <div class="slider-wrapper">
                                    <button class="nav-btn prev" onclick="moveSlide('track2', -1)">
                                        <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"></polyline></svg>
                                    </button>
                                    <div class="slider-overflow">
                                        <div class="tips-track" id="track2">
                                            <div class="tips-grid">
                                                <div class="tips-card" onclick="openModal(this)" data-title="Deteksi" data-desc="Cek lubang dini."><div class="image-box">(Gbr A)</div><p class="tips-label">Deteksi Dini</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Gula" data-desc="Kurangi manis."><div class="image-box">(Gbr B)</div><p class="tips-label">Kurangi Gula</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Kalsium" data-desc="Susu dan keju."><div class="image-box">(Gbr C)</div><p class="tips-label">Nutrisi Kalsium</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Fluoride" data-desc="Pasta fluoride."><div class="image-box">(Gbr D)</div><p class="tips-label">Gunakan Fluoride</p></div>
                                            </div>
                                            <div class="tips-grid">
                                                <div class="tips-card" onclick="openModal(this)" data-title="Rutin" data-desc="Cek 6 bulan sekali."><div class="image-box">(Gbr E)</div><p class="tips-label">Rutin Periksa</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Air" data-desc="Banyak minum air."><div class="image-box">(Gbr F)</div><p class="tips-label">Minum Air Putih</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Bersih" data-desc="Jaga kebersihan mulut."><div class="image-box">(Gbr G)</div><p class="tips-label">Jaga Kebersihan</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Lidah" data-desc="Sikat lidah juga."><div class="image-box">(Gbr H)</div><p class="tips-label">Bersihkan Lidah</p></div>
                                            </div>
                                        </div>
                                    </div>
                                    <button class="nav-btn next" onclick="moveSlide('track2', 1)">
                                        <svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                    </button>
                                </div>
                            </div>
                        </div> <div class="main-slide">
                            <div class="tips-section">
                                <div class="tips-header"><h2>Kesehatan Gusi & Mulut</h2></div>
                                <div class="slider-wrapper">
                                    <button class="nav-btn prev" onclick="moveSlide('track3', -1)">
                                        <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"></polyline></svg>
                                    </button>
                                    <div class="slider-overflow">
                                        <div class="tips-track" id="track3">
                                            <div class="tips-grid">
                                                <div class="tips-card" onclick="openModal(this)" data-title="Flossing" data-desc="Gunakan benang gigi."><div class="image-box">(Gbr 9)</div><p class="tips-label">Gunakan Flossing</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Scaling" data-desc="Bersihkan karang gigi."><div class="image-box">(Gbr 10)</div><p class="tips-label">Scaling Rutin</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Kumur" data-desc="Gunakan mouthwash."><div class="image-box">(Gbr 11)</div><p class="tips-label">Obat Kumur</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Darah" data-desc="Cek gusi berdarah."><div class="image-box">(Gbr 12)</div><p class="tips-label">Gusi Berdarah</p></div>
                                            </div>
                                            <div class="tips-grid">
                                                <div class="tips-card" onclick="openModal(this)" data-title="Pijat" data-desc="Pijat gusi lembut."><div class="image-box">(Gbr 13)</div><p class="tips-label">Pijat Gusi</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Vitamin" data-desc="Konsumsi Vit C."><div class="image-box">(Gbr 14)</div><p class="tips-label">Vitamin C</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Bau" data-desc="Atasi bau mulut."><div class="image-box">(Gbr 15)</div><p class="tips-label">Atasi Bau Mulut</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Segar" data-desc="Mulut selalu segar."><div class="image-box">(Gbr 16)</div><p class="tips-label">Nafas Segar</p></div>
                                            </div>
                                        </div>
                                    </div>
                                    <button class="nav-btn next" onclick="moveSlide('track3', 1)">
                                        <svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                    </button>
                                </div>
                            </div>

                            <div class="tips-section">
                                <div class="tips-header"><h2>Gaya Hidup Gigi Sehat</h2></div>
                                <div class="slider-wrapper">
                                    <button class="nav-btn prev" onclick="moveSlide('track4', -1)">
                                        <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"></polyline></svg>
                                    </button>
                                    <div class="slider-overflow">
                                        <div class="tips-track" id="track4">
                                            <div class="tips-grid">
                                                <div class="tips-card" onclick="openModal(this)" data-title="Air" data-desc="Minum cukup air."><div class="image-box">(Gbr I)</div><p class="tips-label">Minum Air Putih</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Serat" data-desc="Makan buah serat."><div class="image-box">(Gbr J)</div><p class="tips-label">Konsumsi Serat</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Kopi" data-desc="Kurangi kopi/teh."><div class="image-box">(Gbr K)</div><p class="tips-label">Kurangi Kopi</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Rokok" data-desc="Hindari rokok."><div class="image-box">(Gbr L)</div><p class="tips-label">Hindari Rokok</p></div>
                                            </div>
                                            <div class="tips-grid">
                                                <div class="tips-card" onclick="openModal(this)" data-title="Soda" data-desc="Hindari soda."><div class="image-box">(Gbr M)</div><p class="tips-label">Hindari Soda</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Cermin" data-desc="Cek gigi mandiri."><div class="image-box">(Gbr N)</div><p class="tips-label">Cek Mandiri</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Kumur" data-desc="Kumur usai makan."><div class="image-box">(Gbr O)</div><p class="tips-label">Kumur Air</p></div>
                                                <div class="tips-card" onclick="openModal(this)" data-title="Tidur" data-desc="Cukup istirahat."><div class="image-box">(Gbr P)</div><p class="tips-label">Cukup Tidur</p></div>
                                            </div>
                                        </div>
                                    </div>
                                    <button class="nav-btn next" onclick="moveSlide('track4', 1)">
                                        <svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                    </button>
                                </div>
                            </div>
                        </div> </div>
                </div>

                <button class="nav-btn main-nav next" onclick="moveSlide('main-track', 1)">
                    <svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </button>
            </div>
        </section>

        <section id="page-5" class="page regis-section-unique">
            <div class="regis-main-container">
                <div class="regis-carousel-wrapper">
                    <button class="regis-nav-btn left" onclick="moveRegisSlide(-1)">
                        <svg viewBox="0 0 24 24"><path fill="currentColor" d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
                    </button>

                    <div class="regis-slider-window">
                        <div class="regis-slider-track" id="regisTrack">
                            
                            <div class="regis-card-item active">
                                <div class="regis-card-inner">
                                    <div class="regis-card-header">
                                        <h3>Tambal Gigi <span class="regis-subtitle">(Dewasa)</span></h3>
                                    </div>
                                    <div class="regis-card-body">
                                        <ul class="regis-features">
                                            <li>Rincian 1</li>
                                            <li>Rincian 2</li>
                                            <li>Rincian 3</li>
                                            <li>Rincian 4</li>
                                        </ul>
                                    </div>

                                    <button class="info-detail-btn" onclick="openInfoModal('Tambal Gigi', 'Detail penjelasan mengenai layanan tambal gigi dewasa...')">
                                        Info Selengkapnya
                                    </button>

                                    <div class="regis-card-footer">
                                        <div class="regis-doctor-info">
                                            <div class="regis-doc-box">
                                                <p class="regis-doc-name">drg Aris Widianto</p>
                                                <p class="regis-doc-detail">Setiap Hari Kerja<br>Sore : 18.00-21.00</p>
                                            </div>
                                            <div class="regis-doc-line"></div>
                                            <div class="regis-doc-box">
                                                <p class="regis-doc-name">drg Yoshihayu Reskiasih</p>
                                                <p class="regis-doc-detail">Sabtu dan Minggu : 09.00-11.00 WIB / Sesuai Perjanjian<br>Sore : 18.00-21.00</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="regis-card-item">
                                <div class="regis-card-inner">
                                    <div class="regis-card-header">
                                        <h3>Scaling Gigi <span class="regis-subtitle">(Umum)</span></h3>
                                    </div>
                                    <div class="regis-card-body">
                                        <ul class="regis-features">
                                            <li>Pembersihan Karang</li>
                                            <li>Polishing</li>
                                        </ul>
                                    </div>

                                    <button class="info-detail-btn" onclick="openInfoModal('Tambal Gigi', 'Detail penjelasan mengenai layanan tambal gigi dewasa...')">
                                        Info Selengkapnya
                                    </button>

                                    <div class="regis-card-footer">
                                        <div class="regis-doctor-info">
                                            <div class="regis-doc-box">
                                                <p class="regis-doc-name">drg Aris Widianto</p>
                                                <p class="regis-doc-detail">Setiap Hari Kerja<br>Sore : 18.00-21.00</p>
                                            </div>
                                            <div class="regis-doc-line"></div>
                                            <div class="regis-doc-box">
                                                <p class="regis-doc-name">drg Yoshihayu Reskiasih</p>
                                                <p class="regis-doc-detail">Sabtu dan Minggu : 09.00-11.00 WIB<br>Sore : 18.00-21.00</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="regis-card-item">
                                <div class="regis-card-inner">
                                    <div class="regis-card-header">
                                        <h3>Cabut Gigi <span class="regis-subtitle">(Anak/Dewasa)</span></h3>
                                    </div>
                                    <div class="regis-card-body">
                                        <ul class="regis-features">
                                            <li>Pencabutan Gigi Susu/Permanen</li>
                                            <li>Anestesi Lokal</li>
                                            <li>Konsultasi Pasca Tindakan</li>
                                        </ul>
                                    </div>

                                    <button class="info-detail-btn" onclick="openInfoModal('Tambal Gigi', 'Detail penjelasan mengenai layanan tambal gigi dewasa...')">
                                        Info Selengkapnya
                                    </button>

                                    <div class="regis-card-footer">
                                        <div class="regis-doctor-info">
                                            <div class="regis-doc-box">
                                                <p class="regis-doc-name">drg Aris Widianto</p>
                                                <p class="regis-doc-detail">Setiap Hari Kerja<br>Sore : 18.00-21.00</p>
                                            </div>
                                            <div class="regis-doc-line"></div>
                                            <div class="regis-doc-box">
                                                <p class="regis-doc-name">drg Yoshihayu Reskiasih</p>
                                                <p class="regis-doc-detail">Sabtu dan Minggu : 09.00-11.00 WIB<br>Sore : 18.00-21.00</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="regis-card-item">
                                <div class="regis-card-inner">
                                    <div class="regis-card-header">
                                        <h3>Pembersihan Karang Gigi</h3>
                                    </div>
                                    <div class="regis-card-body">
                                        <ul class="regis-features">
                                            <li>Pencabutan Gigi Susu/Permanen</li>
                                            <li>Anestesi Lokal</li>
                                            <li>Konsultasi Pasca Tindakan</li>
                                        </ul>
                                    </div>

                                    <button class="info-detail-btn" onclick="openInfoModal('Tambal Gigi', 'Detail penjelasan mengenai layanan tambal gigi dewasa...')">
                                        Info Selengkapnya
                                    </button>


                                    <div class="regis-card-footer">
                                        <div class="regis-doctor-info">
                                            <div class="regis-doc-box">
                                                <p class="regis-doc-name">drg Aris Widianto</p>
                                                <p class="regis-doc-detail">Setiap Hari Kerja<br>Sore : 18.00-21.00</p>
                                            </div>
                                            <div class="regis-doc-line"></div>
                                            <div class="regis-doc-box">
                                                <p class="regis-doc-name">drg Yoshihayu Reskiasih</p>
                                                <p class="regis-doc-detail">Sabtu dan Minggu : 09.00-11.00 WIB<br>Sore : 18.00-21.00</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <button class="regis-nav-btn right" onclick="moveRegisSlide(1)">
                        <svg viewBox="0 0 24 24"><path fill="currentColor" d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
                    </button>
                </div>

                <div style="display: flex; justify-content: center; align-items: center; gap: 20px; width: 100%; margin-top: 40px; margin-bottom: 20px;">
                    
                    <button class="regis-btn-action" 
                            onclick="openRegisModal('Pendaftaran Umum', event)">
                        Daftar
                    </button>

                    <a href="https://wa.me/6285229771906" target="_blank" class="konsul-btn" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">
                        Konsultasi
                    </a>

                </div>
            </div>
        </section>

    </main>

    <div id="experienceModal" class="modal-overlay modal-pengalaman" onclick="closeModalOutside(event)">
        <div class="modal-content">
            
            <img id="modalImage" src="" alt="Preview" style="width: 100%; height: 250px; object-fit: cover; display: none; border-radius: 0;">

            <div class="modal-body">
                <h2 id="modalTitle"></h2>
                <div class="modal-divider"></div>
                <p id="modalDescription"></p>
            </div>
        </div>
    </div>
    <div id="regisModal" class="regis-modal-overlay">
        <div class="regis-modal-content">
            <div class="regis-modal-header">
                <h2>Form Pendaftaran</h2>
                <span class="regis-modal-close" onclick="closeRegisModal()">&times;</span>
            </div>
            <div class="regis-modal-body">
                <form id="registrationForm" action="simpan.php" method="POST">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" placeholder="Masukkan nama Anda" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Nomor WhatsApp</label>
                        <input type="tel" name="whatsapp" placeholder="Contoh: 08123456789" required>
                    </div>

                    <div class="form-group">
                        <label>NIK (Sesuai KTP)</label>
                        <input type="text" name="nik" id="nik_input" placeholder="Masukkan 16 digit NIK" required maxlength="16">
                        <small id="nik_status" style="display: block; margin-top: 5px; font-weight: bold;"></small>
                    </div>

                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <div style="display: flex; gap: 20px; margin-top: 8px;">
                            <label style="display: flex; align-items: center; gap: 8px; font-weight: normal; cursor: pointer;">
                                <input type="radio" name="jenis_kelamin" value="Laki-laki" required style="width: 18px; height: 18px; accent-color: #486E7E;"> 
                                Laki-laki
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; font-weight: normal; cursor: pointer;">
                                <input type="radio" name="jenis_kelamin" value="Perempuan" style="width: 18px; height: 18px; accent-color: #486E7E;"> 
                                Perempuan
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <div style="display: flex; gap: 20px; margin-top: 8px;">
                            <label style="display: flex; align-items: center; gap: 8px; font-weight: normal; cursor: pointer;">
                                <input type="radio" name="kategori_pasien" value="Baru" onchange="togglePasienBaruFields(true)" checked style="width: 18px; height: 18px; accent-color: #486E7E;"> 
                                Pasien Baru
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; font-weight: normal; cursor: pointer;">
                                <input type="radio" name="kategori_pasien" value="Lama" onchange="togglePasienBaruFields(false)" style="width: 18px; height: 18px; accent-color: #486E7E;"> 
                                Pasien Lama
                            </label>
                        </div>
                    </div>

                    <div id="additionalFields" class="form-extra-fields show">
                        <div class="fields-inner">
                            <div class="form-group">
                                <label>Tempat, Tanggal Lahir</label>
                                <input type="text" name="ttl" placeholder="Contoh: Jakarta, 01-01-1990">
                            </div>
                            <div class="form-group">
                                <label>Alamat Lengkap</label>
                                <textarea name="alamat" placeholder="Masukkan alamat domisili saat ini" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Keluhan</label>
                        <textarea name="keluhan" placeholder="Ceritakan keluhan Anda" rows="3"></textarea>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 20px !important;">
                        <label>Pilih Dokter</label>
                        <select name="dokter" id="pilihDokter" onchange="tampilkanJadwal()" required>
                            <option value="" disabled selected>Pilih Dokter Gigi</option>
                            <option value="drg. Yoshi">drg. Yoshi</option>
                            <option value="drg. Aris">drg. Aris</option>
                        </select>
                    </div>

                    <div id="boxJadwal" style="display:none; margin-top: -15px; margin-bottom: 15px; padding: 12px; background: #f0f7f9; border-left: 4px solid #486E7E; border-radius: 10px; font-size: 0.9rem;">
                        <div id="isiJadwal" style="color: #333; line-height: 1.5;"></div>
                    </div>
                    
                    <div class="form-group">
                        <label>Waktu & Tanggal</label>
                        <div style="display: flex; gap: 10px;">
                            <input type="date" name="tanggal" class="form-control" style="flex: 2;" required>
                            <input type="time" name="waktu" class="form-control" style="flex: 1;" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="regis-btn-confirm">Daftar Sekarang</button>
                </form>
            </div>
        </div>
    </div>

    <div id="infoModal" class="regis-modal-overlay">
        <div class="regis-modal-content" id="infoModalContent">
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="modals.js?v=1.1"></script>
    <script src="global.js?v=1.1"></script>
    <script src="page1.js?v=1.1"></script> 
    <script src="page2.js?v=1.1"></script>
    <script src="page3.js?v=1.1"></script>
    <script src="page5.js?v=1.1"></script>

</body>
</html>