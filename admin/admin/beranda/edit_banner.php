<?php 
// File: admin/beranda/edit_banner.php
session_start();

$page_title = "Edit Banner Utama";
$current_page = "edit_banner";
$base_url = '../';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="/admin/asset/css/style_admin.css">
</head>
<body>

    <div class="sidebar">
        <h2>ADMIN NCS LAB</h2>
        
        <a href="../index.php">Dashboard</a>
        
        <a href="edit_beranda.php">Edit Beranda & Deskripsi</a>
        <a href="edit_banner.php" class="active">Edit Banner Utama</a>
        
        <div class="menu-header">PENGATURAN TAMPILAN</div>
        <a href="../profil/edit_logo.php">Edit Logo Polinema & JTI</a>
        <a href="../include/edit_header.php">Edit Header Title</a>
        <a href="../include/edit_footer.php">Edit Footer Details</a>

        <div class="menu-header">MANAJEMEN KONTEN</div>
        
        <div class="dropdown-item">
            <a href="javascript:void(0);" class="dropdown-toggle" onclick="toggleMenu('manajemenKonten')">
                PROFIL
                <span class="dropdown-icon" id="icon-manajemenKonten">></span>
            </a>
            <div class="submenu-wrapper" id="manajemenKonten">
                <a href="../profil/edit_visi_misi.php">Visi & Misi</a>
                <a href="../profil/edit_struktur.php">Struktur Organisasi</a>
            </div>
        </div>
        
        <div class="dropdown-item">
            <a href="javascript:void(0);" class="dropdown-toggle" onclick="toggleMenu('galeriMenu')">
                GALERI
                <span class="dropdown-icon" id="icon-galeriMenu">></span>
            </a>
            <div class="submenu-wrapper" id="galeriMenu">
                <div class="menu-subheader">GALERI FOTO/VIDEO</div>
                <a href="../galeri/tambah_galeri.php">Tambah Galeri</a>
                <a href="../galeri/edit_galeri.php">Kelola Galeri</a>
                <div class="menu-subheader">AGENDA</div>
                <a href="../galeri/tambah_agenda.php">Tambah Agenda</a>
                <a href="../galeri/edit_agenda.php">Kelola Agenda</a>
            </div>
        </div>
        
        <div class="dropdown-item">
            <a href="javascript:void(0);" class="dropdown-toggle" onclick="toggleMenu('arsipMenu')">
                ARSIP
                <span class="dropdown-icon" id="icon-arsipMenu">></span>
            </a>
            <div class="submenu-wrapper" id="arsipMenu">
                <div class="menu-subheader">PENELITIAN</div>
                <a href="../arsip/tambah_penelitian.php">Tambah Penelitian</a>
                <a href="../arsip/edit_penelitian.php">Kelola Penelitian</a>
                <div class="menu-subheader">PENGABDIAN</div>
                <a href="../arsip/tambah_pengabdian.php">Tambah Pengabdian</a>
                <a href="../arsip/edit_pengabdian.php">Kelola Pengabdian</a>
            </div>
        </div>

        <div class="dropdown-item">
            <a href="javascript:void(0);" class="dropdown-toggle" onclick="toggleMenu('layananMenu')">
                LAYANAN
                <span class="dropdown-icon" id="icon-layananMenu">></span>
            </a>
            <div class="submenu-wrapper" id="layananMenu">
                <a href="../layanan/edit_sarana_prasarana.php">Sarana & Prasarana</a>
                <a href="../layanan/lihat_pesan.php">Pesan Konsultatif</a>
            </div>
        </div>
        
        <a href="../logout.php" style="margin-top: 20px;">Logout</a>
    </div>

    <div class="content">
        <div class="admin-header">
            <h1><?php echo $page_title; ?></h1>
        </div>
        
        <?php if(isset($_GET['success'])): ?>
        <div class="alert-success">
            Banner berhasil diperbarui!
        </div>
        <?php endif; ?>
        
        <form id="formBanner" method="POST" enctype="multipart/form-data">
            
            <fieldset>
                <legend>Banner Utama Website</legend>
                
                <div class="form-group">
                    <label for="judul_banner">Judul Banner <span style="color: red;">*</span></label>
                    <input type="text" id="judul_banner" name="judul_banner" 
                           value="Network & Cyber Security Laboratory" required>
                </div>
                
                <div class="form-group">
                    <label for="subjudul_banner">Sub Judul Banner</label>
                    <input type="text" id="subjudul_banner" name="subjudul_banner" 
                           value="Politeknik Negeri Malang">
                </div>
                
                <div class="form-group">
                    <label for="deskripsi_banner">Deskripsi Singkat</label>
                    <textarea id="deskripsi_banner" name="deskripsi_banner" rows="4">Pusat Penelitian dan Pengembangan Keamanan Jaringan dan Cyber Security</textarea>
                </div>
                
                <div class="form-group">
                    <label for="gambar_banner">Gambar Banner (JPG/PNG, Max 5MB)</label>
                    <input type="file" id="gambar_banner" name="gambar_banner" 
                           accept="image/*"
                           onchange="previewImage(this, 'preview_banner')">
                    <small style="color: #666; display: block; margin-top: 5px;">
                        Resolusi yang disarankan: 1920x600 pixels
                    </small>
                </div>
                
                <div class="form-group">
                    <label>Preview Banner Saat Ini</label>
                    <img id="preview_banner" 
                         src="<?php echo $base_url; ?>asset/img/banner_default.jpg" 
                         alt="Banner" 
                         style="max-width: 100%; display: block; margin-top: 10px; border: 2px solid #ddd;">
                </div>
            </fieldset>
            
            <fieldset>
                <legend>Tombol Call-to-Action (Opsional)</legend>
                
                <div class="form-group">
                    <label for="teks_tombol">Teks Tombol</label>
                    <input type="text" id="teks_tombol" name="teks_tombol" 
                           value="Pelajari Lebih Lanjut">
                </div>
                
                <div class="form-group">
                    <label for="link_tombol">Link Tombol</label>
                    <input type="url" id="link_tombol" name="link_tombol" 
                           placeholder="https://example.com">
                </div>
            </fieldset>
            
            <div class="form-group" style="padding: 0 20px;">
                <button type="submit" class="btn-primary" name="submit">
                    Simpan Banner
                </button>
                <a href="../index.php" class="btn-secondary" 
                   style="margin-left: 10px; text-decoration: none; display: inline-block;">
                    Batal
                </a>
            </div>
            
        </form>
        
        <div class="card" style="margin-top: 30px;">
            <div class="card-header">
                <h3>Tips Banner yang Menarik</h3>
            </div>
            <ul style="line-height: 1.8; color: #555; padding-left: 20px;">
                <li>Gunakan gambar berkualitas tinggi dengan resolusi 1920x600 pixels</li>
                <li>Pastikan teks banner mudah dibaca dengan kontras yang baik</li>
                <li>Banner akan ditampilkan di halaman utama website</li>
                <li>Gunakan pesan yang singkat, jelas, dan menarik perhatian</li>
            </ul>
        </div>
    </div>

    <script src="<?php echo $base_url; ?>/admin/asset/js/script_admin.js"></script>
</body>
</html>