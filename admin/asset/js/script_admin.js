// File: admin/asset/js/script_admin.js

/**
 * Fungsi untuk toggle dropdown menu di sidebar
 * @param {string} menuId - ID dari submenu wrapper yang akan di-toggle
 */
function toggleMenu(menuId) {
    const submenu = document.getElementById(menuId);
    const icon = document.getElementById('icon-' + menuId);
    
    if (!submenu || !icon) return;
    
    // Toggle max-height untuk animasi smooth
    if (submenu.style.maxHeight && submenu.style.maxHeight !== '0px') {
        // Tutup menu
        submenu.style.maxHeight = '0px';
        icon.classList.remove('active');
    } else {
        // Buka menu - set max-height ke scrollHeight untuk animasi smooth
        submenu.style.maxHeight = submenu.scrollHeight + 'px';
        icon.classList.add('active');
    }
}

/**
 * Event listener untuk memastikan dropdown berfungsi setelah halaman dimuat
 */
document.addEventListener('DOMContentLoaded', function() {
    // Inisialisasi semua submenu dengan max-height 0
    const submenus = document.querySelectorAll('.submenu-wrapper');
    submenus.forEach(function(submenu) {
        submenu.style.maxHeight = '0px';
    });
    
    // Optional: Buka menu yang aktif secara default
    // Deteksi halaman aktif berdasarkan URL
    const currentPath = window.location.pathname;
    
    // Jika halaman saat ini ada di submenu tertentu, buka submenu tersebut
    if (currentPath.includes('/profil/')) {
        toggleMenu('manajemenKonten');
    } else if (currentPath.includes('/galeri/')) {
        toggleMenu('galeriMenu');
    } else if (currentPath.includes('/arsip/')) {
        toggleMenu('arsipMenu');
    } else if (currentPath.includes('/layanan/')) {
        toggleMenu('layananMenu');
    }
    
    // Tandai link yang aktif
    const links = document.querySelectorAll('.sidebar a[href]');
    links.forEach(function(link) {
        // Dapatkan href absolut
        const linkPath = link.getAttribute('href');
        const currentFile = window.location.pathname.split('/').pop();
        
        // Cek apakah link mengarah ke file yang sedang dibuka
        if (linkPath && linkPath.includes(currentFile) && currentFile !== '') {
            link.classList.add('active');
        }
    });
});

/**
 * Fungsi untuk konfirmasi sebelum logout
 */
function confirmLogout() {
    return confirm('Apakah Anda yakin ingin keluar dari dashboard admin?');
}

/**
 * Fungsi untuk konfirmasi hapus data
 * @param {string} itemName - Nama item yang akan dihapus
 */
function confirmDelete(itemName) {
    return confirm('Apakah Anda yakin ingin menghapus ' + itemName + '?');
}

/**
 * Fungsi untuk preview gambar sebelum upload
 * @param {HTMLInputElement} input - Input file element
 * @param {string} previewId - ID dari elemen img untuk preview
 */
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    
    if (!preview) {
        console.error('Preview element not found: ' + previewId);
        return;
    }
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        
        // Validasi tipe file
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!allowedTypes.includes(file.type)) {
            alert('Tipe file tidak diizinkan. Gunakan JPG, PNG, atau GIF.');
            input.value = '';
            return;
        }
        
        // Validasi ukuran file (max 2MB)
        const maxSize = 2 * 1024 * 1024; // 2MB
        if (file.size > maxSize) {
            alert('Ukuran file terlalu besar. Maksimal 2MB.');
            input.value = '';
            return;
        }
        
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        
        reader.readAsDataURL(file);
    }
}

/**
 * Fungsi untuk validasi form sebelum submit
 * @param {string} formId - ID dari form yang akan divalidasi
 */
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    let firstInvalidField = null;
    
    requiredFields.forEach(function(field) {
        if (!field.value.trim()) {
            field.style.borderColor = 'red';
            isValid = false;
            if (!firstInvalidField) {
                firstInvalidField = field;
            }
        } else {
            field.style.borderColor = '#ccc';
        }
    });
    
    if (!isValid) {
        alert('Mohon lengkapi semua field yang wajib diisi!');
        if (firstInvalidField) {
            firstInvalidField.focus();
        }
    }
    
    return isValid;
}

/**
 * Auto-hide alert messages setelah beberapa detik
 */
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert-success, .alert-danger, .alert-info');
    
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.style.display = 'none';
            }, 500);
        }, 3000); // Hide after 3 seconds
    });
});

/**
 * Fungsi untuk menampilkan loading state pada tombol
 * @param {HTMLButtonElement} button - Tombol yang akan diberi loading state
 */
function setLoadingButton(button, isLoading) {
    if (isLoading) {
        button.disabled = true;
        button.dataset.originalText = button.textContent;
        button.textContent = 'Memproses...';
        button.style.opacity = '0.6';
    } else {
        button.disabled = false;
        button.textContent = button.dataset.originalText || button.textContent;
        button.style.opacity = '1';
    }
}

/**
 * Fungsi helper untuk format tanggal Indonesia
 * @param {string} dateString - String tanggal dalam format YYYY-MM-DD
 */
function formatTanggalIndonesia(dateString) {
    const bulan = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    const date = new Date(dateString);
    const tanggal = date.getDate();
    const bulanNama = bulan[date.getMonth()];
    const tahun = date.getFullYear();
    
    return tanggal + ' ' + bulanNama + ' ' + tahun;
}

/**
 * Fungsi untuk konfirmasi dengan custom message
 * @param {string} message - Pesan konfirmasi
 * @param {function} callback - Fungsi yang akan dijalankan jika dikonfirmasi
 */
function showConfirmation(message, callback) {
    if (confirm(message)) {
        if (typeof callback === 'function') {
            callback();
        }
        return true;
    }
    return false;
}

/**
 * Fungsi untuk copy text ke clipboard
 * @param {string} text - Text yang akan dicopy
 */
function copyToClipboard(text) {
    const tempInput = document.createElement('input');
    tempInput.value = text;
    document.body.appendChild(tempInput);
    tempInput.select();
    document.execCommand('copy');
    document.body.removeChild(tempInput);
    
    alert('Berhasil disalin ke clipboard!');
}

/**
 * Fungsi untuk toggle password visibility
 * @param {string} inputId - ID dari input password
 */
function togglePasswordVisibility(inputId) {
    const input = document.getElementById(inputId);
    if (!input) return;
    
    if (input.type === 'password') {
        input.type = 'text';
    } else {
        input.type = 'password';
    }
}

/**
 * Fungsi untuk validasi email
 * @param {string} email - Email yang akan divalidasi
 */
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * Fungsi untuk validasi URL
 * @param {string} url - URL yang akan divalidasi
 */
function isValidURL(url) {
    try {
        new URL(url);
        return true;
    } catch (e) {
        return false;
    }
}

/**
 * Fungsi untuk auto-resize textarea
 */
document.addEventListener('DOMContentLoaded', function() {
    const textareas = document.querySelectorAll('textarea[data-autoresize]');
    
    textareas.forEach(function(textarea) {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });
    });
});

/**
 * Fungsi untuk search/filter tabel
 * @param {string} inputId - ID dari input search
 * @param {string} tableId - ID dari tabel yang akan di-filter
 */
function searchTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    
    if (!input || !table) return;
    
    const filter = input.value.toUpperCase();
    const rows = table.getElementsByTagName('tr');
    
    for (let i = 1; i < rows.length; i++) { // Mulai dari 1 untuk skip header
        const cells = rows[i].getElementsByTagName('td');
        let found = false;
        
        for (let j = 0; j < cells.length; j++) {
            const cellText = cells[j].textContent || cells[j].innerText;
            if (cellText.toUpperCase().indexOf(filter) > -1) {
                found = true;
                break;
            }
        }
        
        rows[i].style.display = found ? '' : 'none';
    }
}

function toggleMenu(menuId) {
    const submenu = document.getElementById(menuId);
    const icon = document.getElementById('icon-' + menuId);

    // Toggle (sembunyikan/tampilkan) submenu
    if (submenu.style.display === 'block') {
        submenu.style.display = 'none';
        icon.textContent = '>'; // Atur ikon ke '>' (tertutup)
    } else {
        submenu.style.display = 'block';
        icon.textContent = 'v'; // Atur ikon ke 'v' (terbuka)
    }
}

// Log untuk debugging
console.log('Admin script loaded successfully');