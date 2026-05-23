/* ============================================================
   LOGIKA MODAL: ZOOM + FADE + POSITIONING
   ============================================================ */

let activeOriginalRect = null;

/**
 * Fungsi pembantu untuk mengelola Fade Out Background
 */
function handleFadeOut(modal, content, callback) {
    if (!modal) return;
    modal.classList.remove('active');
    modal.style.opacity = '0';
    modal.style.transition = 'opacity 0.5s ease'; 

    if (content && activeOriginalRect) {
        content.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
        content.style.top = activeOriginalRect.top + 'px';
        content.style.left = activeOriginalRect.left + 'px';
        content.style.width = activeOriginalRect.width + 'px';
        content.style.height = activeOriginalRect.height + 'px';
        content.style.opacity = '0';
    }

    setTimeout(() => {
        modal.style.display = 'none';
        document.body.style.overflow = '';
        if (callback) callback();
    }, 500);
}

/**
 * 1. MODAL PENGALAMAN & TIPS (HALAMAN 2)
 */
function openModal(element) {
    const modal = document.getElementById('experienceModal');
    const content = modal.querySelector('.modal-content');
    
    // Ambil data dari atribut HTML
    const judul = element.getAttribute('data-title');
    const deskripsi = element.getAttribute('data-desc');
    const gambarPath = element.getAttribute('data-img'); // Ambil path gambar
    
    if(!judul || !modal || !content) return;

    // Isi konten teks
    document.getElementById('modalTitle').innerText = judul;
    document.getElementById('modalDescription').innerText = deskripsi;

    // Isi konten GAMBAR
    const modalImg = document.getElementById('modalImage');
    if (gambarPath) {
        modalImg.src = gambarPath;
        modalImg.style.display = 'block';
    } else {
        modalImg.style.display = 'none'; // Sembunyikan jika tidak ada gambar
    }

    activeOriginalRect = element.getBoundingClientRect();

    // Logika animasi zoom tetap sama (JANGAN UBAH)
    content.style.transition = 'none';
    content.style.top = activeOriginalRect.top + 'px';
    content.style.left = activeOriginalRect.left + 'px';
    content.style.width = activeOriginalRect.width + 'px';
    content.style.height = activeOriginalRect.height + 'px';
    content.style.opacity = '0';

    modal.style.display = 'block';
    modal.style.opacity = '0';
    modal.style.transition = 'opacity 0.5s ease';
    document.body.style.overflow = 'hidden';

    requestAnimationFrame(() => {
        setTimeout(() => {
            modal.classList.add('active'); 
            modal.style.opacity = '1'; 
            content.style.transition = 'all 0.6s cubic-bezier(0.32, 0.72, 0, 1)'; 
            content.style.opacity = '1';

            const modalWidth = Math.min(window.innerWidth * 0.9, 800);
            const modalHeight = 800; // Ditinggikan sedikit agar muat dengan gambar
            content.style.top = (window.innerHeight - modalHeight) / 2 + 'px';
            content.style.left = (window.innerWidth - modalWidth) / 2 + 'px';
            content.style.width = modalWidth + 'px';
            content.style.height = modalHeight + 'px';
            content.style.borderRadius = '35px';
        }, 30); 
    });
}

/**
 * 2. MODAL PENDAFTARAN
 */
function openRegisModal(serviceName, e) {
    const event = e || window.event;
    if (!event) return;

    const rect = event.currentTarget.getBoundingClientRect();
    activeOriginalRect = rect;

    const modal = document.getElementById('regisModal');
    const content = modal.querySelector('.regis-modal-content');
    if(!modal || !content) return;

    const targetWidth = Math.min(window.innerWidth * 0.9, 900); 
    const targetHeight = Math.min(window.innerHeight * 0.9, 800); 

    content.style.transition = 'none';
    content.style.top = rect.top + 'px';
    content.style.left = rect.left + 'px';
    content.style.width = rect.width + 'px';
    content.style.height = rect.height + 'px';
    content.style.opacity = '0';

    modal.style.display = 'block';
    modal.style.opacity = '0';
    modal.style.transition = 'opacity 0.5s ease';
    document.body.style.overflow = 'hidden';

    requestAnimationFrame(() => {
        setTimeout(() => {
            modal.classList.add('active');
            modal.style.opacity = '1';
            content.style.transition = 'all 0.6s cubic-bezier(0.32, 0.72, 0, 1)';
            content.style.opacity = '1';
            content.style.top = (window.innerHeight - targetHeight) / 2 + 'px';
            content.style.left = (window.innerWidth - targetWidth) / 2 + 'px';
            content.style.width = targetWidth + 'px';
            content.style.height = targetHeight + 'px';
        }, 30);
    });
}

function closeRegisModal() {
    const modal = document.getElementById('regisModal');
    if (!modal) return;
    const content = modal.querySelector('.regis-modal-content');
    handleFadeOut(modal, content);
}

/**
 * 3. MODAL INFO SELENGKAPNYA
 */
function openInfoModal(title, detailText, e) {
    const event = e || window.event;
    if (!event) return;

    const rect = event.currentTarget.getBoundingClientRect();
    activeOriginalRect = rect;

    const modal = document.getElementById('infoModal');
    const content = document.getElementById('infoModalContent');
    if (!modal || !content) return;

    content.innerHTML = `
        <div class="regis-modal-header">
            <h2 style="color: #486E7E; margin: 0;">${title}</h2>
            <span class="regis-modal-close" onclick="closeInfoModal()">&times;</span>
        </div>
        <div class="regis-modal-body" style="padding: 20px; font-size: 1rem; line-height: 1.6; color: #555;">
            ${detailText}
        </div>
    `;

    const targetWidth = Math.min(window.innerWidth * 0.9, 600); 
    const targetHeight = Math.min(window.innerHeight * 0.9, 400); 

    content.style.transition = 'none';
    content.style.top = activeOriginalRect.top + 'px';
    content.style.left = activeOriginalRect.left + 'px';
    content.style.width = activeOriginalRect.width + 'px';
    content.style.height = activeOriginalRect.height + 'px';
    content.style.opacity = '0';

    modal.style.display = 'block';
    modal.style.opacity = '0';
    modal.style.transition = 'opacity 0.5s ease';
    document.body.style.overflow = 'hidden';

    requestAnimationFrame(() => {
        setTimeout(() => {
            modal.classList.add('active');
            modal.style.opacity = '1';
            content.style.transition = 'all 0.6s cubic-bezier(0.32, 0.72, 0, 1)';
            content.style.opacity = '1';
            content.style.top = (window.innerHeight - targetHeight) / 2 + 'px';
            content.style.left = (window.innerWidth - targetWidth) / 2 + 'px';
            content.style.width = targetWidth + 'px';
            content.style.height = targetHeight + 'px';
        }, 30);
    });
}

function closeInfoModal() {
    const modal = document.getElementById('infoModal');
    const content = document.getElementById('infoModalContent');
    handleFadeOut(modal, content);
}

/**
 * 4. FUNGSI TUTUP MODAL GLOBAL (Optimasi)
 */
function closeModal() {
    const successModal = document.getElementById('customAlert');
    const expModal = document.getElementById('experienceModal');

    // Tutup Modal Terima Kasih
    if (successModal && (successModal.classList.contains('active') || successModal.style.display === 'flex')) {
        successModal.classList.remove('active');
        successModal.style.opacity = '0';
        setTimeout(() => {
            successModal.style.display = 'none';
            document.body.style.overflow = 'auto'; 
        }, 500);
    }

    // Tutup Modal Pengalaman jika ada (Tanpa merusak handleFadeOut)
    if (expModal && expModal.style.display !== 'none') {
        const content = expModal.querySelector('.modal-content');
        handleFadeOut(expModal, content);
    }
}

/**
 * 5. GLOBAL CLOSING LOGIC (REVISI TOTAL UNTUK HALAMAN 2)
 */
window.addEventListener('click', function(event) {
    // Cek Modal Pengalaman (Halaman 2)
    if (event.target.id === 'experienceModal') {
        const modal = document.getElementById('experienceModal');
        const content = modal.querySelector('.modal-content');
        handleFadeOut(modal, content);
    }
    
    // Cek Modal Pendaftaran
    if (event.target.id === 'regisModal') {
        closeRegisModal();
    }
    
    // Cek Modal Info
    if (event.target.id === 'infoModal') {
        closeInfoModal();
    }
    
    // Cek Modal Sukses
    if (event.target.id === 'customAlert') {
        closeModal();
    }
});

/**
 * Logika Escape Key
 */
document.addEventListener('keydown', function(e) {
    if (e.key === "Escape") {
        const expModal = document.getElementById('experienceModal');
        if (expModal && expModal.style.display !== 'none') {
            handleFadeOut(expModal, expModal.querySelector('.modal-content'));
        }
        closeRegisModal();
        closeInfoModal();
        closeModal();
    }
});