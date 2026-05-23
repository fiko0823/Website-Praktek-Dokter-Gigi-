$(document).ready(function() {
    // 1. Matikan fungsi showSuccessModal agar tidak dipanggil siapapun
    window.showSuccessModal = function(e) { 
        if(e) e.preventDefault(); 
        return true; 
    };

    // 2. Timpa fungsi alert bawaan hanya untuk pesan yang mengandung "Catatan"
    const originalAlert = window.alert;
    window.alert = function(message) {
        if (message.includes("Catatan:")) {
            // Paksa pesannya jadi bersih
            originalAlert("TERIMA KASIH SUDAH MENDAFTAR..., SILAHKAN TUNGGU INFO SELANJUTNYA MELALUI WHATSAPP");
        } else {
            originalAlert(message);
        }
    }

    // --- 2. LOGIKA NAVIGASI DAN SCROLL SNAP (TIDAK DIUBAH) ---
    const sections = document.querySelectorAll('.page');
    const navLinks = document.querySelectorAll('.nav-link');
    const indicator = document.querySelector('.nav-indicator');
    const snapContainer = document.querySelector('.snap-container');

    let currentPageIndex = 0;
    let isThrottled = false; 

    // Fungsi Gerakkan Indikator Navigasi
    function moveIndicator(element) {
        if (!element || !indicator) return;
        indicator.style.width = `${element.offsetWidth}px`;
        indicator.style.left = `${element.offsetLeft}px`;
        indicator.style.height = `${element.offsetHeight}px`;
    }

    // Logika Navigasi Klik (Menu)
    navLinks.forEach((link, index) => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            currentPageIndex = index;
            const targetId = link.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                targetElement.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // Scroll Mouse Per Halaman (Snap)
    if (snapContainer) {
        snapContainer.addEventListener('wheel', function(e) {
            e.preventDefault(); 
            if (isThrottled) return;
            isThrottled = true;

            if (e.deltaY > 0) {
                if (currentPageIndex < sections.length - 1) currentPageIndex++;
            } else {
                if (currentPageIndex > 0) currentPageIndex--;
            }

            sections[currentPageIndex].scrollIntoView({ behavior: 'smooth' });
            setTimeout(() => { isThrottled = false; }, 800); 
        }, { passive: false });
    }

    // Navigasi Keyboard
    window.addEventListener('keydown', function(e) {
        if (['ArrowDown', 'PageDown'].includes(e.code)) {
            if (currentPageIndex < sections.length - 1) {
                currentPageIndex++;
                sections[currentPageIndex].scrollIntoView({ behavior: 'smooth' });
            }
        }
        if (['ArrowUp', 'PageUp'].includes(e.code)) {
            if (currentPageIndex > 0) {
                currentPageIndex--;
                sections[currentPageIndex].scrollIntoView({ behavior: 'smooth' });
            }
        }
    });

    // Scroll Spy (Update Indikator saat scroll manual)
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const id = entry.target.getAttribute('id');
                navLinks.forEach((link, index) => {
                    if (link.getAttribute('href') === `#${id}`) {
                        navLinks.forEach(l => l.classList.remove('active'));
                        link.classList.add('active');
                        currentPageIndex = index; 
                        moveIndicator(link);
                    }
                });
            }
        });
    }, { threshold: 0.6 });

    sections.forEach(section => observer.observe(section));
});