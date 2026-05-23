/* ============================================================
   LOGIKA SLIDER HALAMAN 2 (PENGALAMAN) - VERSI SMOOTH
   ============================================================ */

let currentSlideH2 = 0;

function scrollGrid(direction) {
    const track = document.querySelector('#experienceSlider .slider-track');
    if (!track) return;

    // Tentukan index slide
    if (direction === 'right') {
        currentSlideH2 = 1;
    } else {
        currentSlideH2 = 0;
    }

    /**
     * PENJELASAN REVISI SMOOTH:
     * 1. Durasi diubah ke 1.5s (1500ms) agar pergeseran lebih lambat.
     * 2. Cubic-bezier(0.25, 1, 0.5, 1) memberikan efek melambat yang sangat halus di akhir (Ease-Out).
     */
    track.style.transition = "transform 1.5s cubic-bezier(0.25, 1, 0.5, 1)";
    
    // Geser track sebesar 50% (karena track 200% lebar, 50% adalah lebar satu layar)
    track.style.transform = `translateX(-${currentSlideH2 * 50}%)`;
    
    updateArrows();
}

function updateArrows() {
    const prevBtn = document.querySelector('.prev-experience');
    const nextBtn = document.querySelector('.next-experience');
    
    if(prevBtn && nextBtn) {
        // Efek transisi pada tombol panah agar tidak berkedip kasar
        prevBtn.style.transition = "opacity 0.5s ease";
        nextBtn.style.transition = "opacity 0.5s ease";

        prevBtn.style.opacity = currentSlideH2 === 0 ? "0.3" : "1";
        nextBtn.style.opacity = currentSlideH2 === 1 ? "0.3" : "1";
        
        // Mencegah klik pada tombol yang sedang tidak aktif (opsional)
        prevBtn.style.pointerEvents = currentSlideH2 === 0 ? "none" : "auto";
        nextBtn.style.pointerEvents = currentSlideH2 === 1 ? "none" : "auto";
    }
}

// Inisialisasi posisi tombol saat halaman dimuat
document.addEventListener('DOMContentLoaded', updateArrows);