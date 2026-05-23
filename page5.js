/* ============================================================
   LOGIKA HALAMAN 5: SLIDER, FORM, & VALIDASI
   ============================================================ */

/* --- Slider Kartu Layanan (TIDAK DISENTUH SAMA SEKALI) --- */
let regisIdx = 0;

function updateRegisSlider() {
    const track = document.getElementById('regisTrack');
    const cards = document.querySelectorAll('.regis-card-item');
    if (!track || cards.length === 0) return;

    cards.forEach((c, i) => {
        c.classList.toggle('active', i === regisIdx);
    });

    const winW = window.innerWidth;
    const cardW = cards[regisIdx].offsetWidth;
    const offset = (winW / 2) - (cardW / 2);
    const moveX = offset - (regisIdx * (cardW + 40)); 

    track.style.transition = "transform 0.6s cubic-bezier(0.32, 0.72, 0, 1)";
    track.style.transform = `translateX(${moveX}px)`;
}

function moveRegisSlide(dir) {
    const cards = document.querySelectorAll('.regis-card-item');
    regisIdx += dir;
    if (regisIdx < 0) regisIdx = 0;
    if (regisIdx >= cards.length) regisIdx = cards.length - 1;
    updateRegisSlider();
}

window.addEventListener('load', updateRegisSlider);
window.addEventListener('resize', updateRegisSlider);


/* --- Form Pendaftaran & Info Layanan (TIDAK DIUBAH) --- */
function togglePasienBaruFields(isNewPatient) {
    const additionalFields = document.getElementById('additionalFields');
    if (!additionalFields) return;
    
    const inputs = additionalFields.querySelectorAll('input, textarea');
    
    if (isNewPatient) {
        additionalFields.classList.add('show');
        inputs.forEach(input => input.setAttribute('required', ''));
    } else {
        additionalFields.classList.remove('show');
        inputs.forEach(input => input.removeAttribute('required'));
    }
}

function tampilkanJadwal() {
    const dokter = document.getElementById("pilihDokter").value;
    const box = document.getElementById("boxJadwal");
    const isi = document.getElementById("isiJadwal");
    let teksJadwal = "";

    if (dokter === "drg. Aris") {
        teksJadwal = "<strong>Jadwal Praktek:</strong><br>• Setiap Hari Kerja<br>• Sore: 18.00 - 21.00";
    } else if (dokter === "drg. Yoshi") {
        teksJadwal = "<strong>Jadwal Praktek:</strong><br>• Sabtu & Minggu: 09.00 - 11.00<br>• Senin - Jumat: 18.00 - 21.00<br>• Sesuai Perjanjian";
    }

    if (teksJadwal !== "") {
        isi.innerHTML = teksJadwal;
        box.classList.add("show-jadwal");
    } else {
        box.classList.remove("show-jadwal");
    }
}


/* --- PERBAIKAN TOTAL TOMBOL DAFTAR & MODAL --- */
$(document).ready(function() {
    function validasiMenyeluruh() {
        const nikInput = $('#nik_input');
        if (nikInput.length === 0) return;

        let nik = nikInput.val().replace(/[^0-9]/g, '');
        nikInput.val(nik); 

        const status = $('input[name="kategori_pasien"]:checked').val();
        const pesan = $('#nik_status');
        const btn = $('.regis-btn-confirm');

        if (nik.length === 16) {
            $.ajax({
                url: 'cek_nik.php',
                type: 'POST',
                data: { nik: nik },
                success: function(response) {
                    if (status === "Lama" && response === "tidak_terdaftar") {
                        pesan.text('Data belum terdaftar, Pilih "Pasien Baru"').css('color', 'red');
                        btn.prop('disabled', true).css('opacity', '0.5');
                    } else if (status === "Baru" && response === "terdaftar") {
                        pesan.text('Data sudah ada, Pilih "Pasien Lama"').css('color', 'orange');
                        btn.prop('disabled', true).css('opacity', '0.5');
                    } else {
                        pesan.text('NIK Valid').css('color', 'green');
                        btn.prop('disabled', false).css('opacity', '1');
                    }
                }
            });
        } else {
            pesan.text('Masukkan 16 digit NIK').css('color', '#888');
            btn.prop('disabled', true).css('opacity', '0.5');
        }
    }

    $('#nik_input').on('input keyup change', validasiMenyeluruh);
    $('input[name="kategori_pasien"]').on('change', validasiMenyeluruh);

    // LOGIKA SUBMIT FORM
    $('#registrationForm').on('submit', function(e) {
        e.preventDefault(); 

        const form = $(this);
        const btn = $('.regis-btn-confirm');
        
        btn.prop('disabled', true).text('Mengirim...');

        $.ajax({
            url: 'simpan.php', 
            type: 'POST',
            data: form.serialize(), 
            success: function(response) {
                // 1. Log ke console untuk pengecekan
                console.log("Respon server:", response);

                // 2. PAKSA MUNCULKAN MODAL (Gunakan JavaScript Murni agar lebih kuat)
                var modal = document.getElementById('customAlert');
                if (modal) {
                    modal.style.display = 'flex'; 
                    $(modal).hide().fadeIn(300); // Animasi tambahan dengan jQuery
                } else {
                    // Jika modal tidak ditemukan di index.php
                    alert("Terima kasih telah mendaftar!\n(Catatan: Elemen id='customAlert' tidak ditemukan di HTML)");
                }
                
                // 3. Reset Form & Button
                form[0].reset();
                $('#nik_status').text('');
                btn.prop('disabled', false).text('Daftar Sekarang').css('opacity', '1');
            },
            error: function(xhr, status, error) {
                alert("Gagal mengirim data. Silakan cek koneksi internet Anda.");
                btn.prop('disabled', false).text('Daftar Sekarang');
            }
        });
    });
});

/**
 * Fungsi penutup modal diletakkan di luar document.ready 
 * agar bisa dipanggil langsung oleh atribut onclick di HTML
 */
function closeModal() {
    var modal = document.getElementById('customAlert');
    if (modal) {
        $(modal).fadeOut(300, function() {
            modal.style.display = 'none';
        });
    }
}