<?php 
// File: admin/include/edit_header.php
session_start();

$page_title = "Edit Header Title";
$current_page = "edit_header";
$base_url = '../';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>/admin/asset/css/style_admin.css">
</head>
<body>

    <div class="sidebar">
        <h2>ADMIN NCS LAB</h2>
        
        <a href="../index.php">Dashboard</a>
        
        <a href="../beranda/edit_beranda.php">Edit Beranda & Deskripsi</a>
        <a href="../beranda/edit_banner.php">Edit Banner Utama</a>
        
        <div class="menu-header">PENGATURAN TAMPILAN</div>
        <a href="../profil/edit_logo.php">Edit Logo Polinema & JTI</a>
        <a href="edit_header.php" class="active">Edit Header Title</a>
        <a href="edit_footer.php">Edit Footer Details</a>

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
            Header berhasil diperbarui!
        </div>
        <?php endif; ?>
        
        <form id="formHeader" method="POST">
            
            <fieldset>
                <legend>Pengaturan Header Website</legend>
                
                <div class="form-group">
                    <label for="site_title">Judul Website <span style="color: red;">*</span></label>
                    <input type="text" id="site_title" name="site_title" required
                           value="Network & Cyber Security Lab">
                    <small style="color: #666; display: block; margin-top: 5px;">
                        Judul utama yang muncul di header website
                    </small>
                </div>
                
                <div class="form-group">
                    <label for="site_tagline">Tagline/Slogan</label>
                    <input type="text" id="site_tagline" name="site_tagline" 
                           value="Politeknik Negeri Malang">
                    <small style="color: #666; display: block; margin-top: 5px;">
                        Sub-judul atau tagline di bawah judul utama
                    </small>
                </div>
                
                <div class="form-group">
                    <label for="contact_email">Email Kontak</label>
                    <input type="email" id="contact_email" name="contact_email" 
                           value="ncslab@polinema.ac.id">
                </div>
                
                <div class="form-group">
                    <label for="contact_phone">Nomor Telepon</label>
                    <input type="text" id="contact_phone" name="contact_phone" 
                           value="(0341) 123456">
                </div>
            </fieldset>
            
            <fieldset>
                <legend>Menu Navigasi</legend>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="show_beranda" checked> 
                        Tampilkan Menu Beranda
                    </label>
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="show_profil" checked> 
                        Tampilkan Menu Profil
                    </label>
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="show_galeri" checked> 
                        Tampilkan Menu Galeri
                    </label>
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="show_arsip" checked> 
                        Tampilkan Menu Arsip
                    </label>
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="show_layanan" checked> 
                        Tampilkan Menu Layanan
                    </label>
                </div>
            </fieldset>
            
            <div class="form-group" style="padding: 0 20px;">
                <button type="submit" class="btn-primary" name="submit">
                    Simpan Perubahan
                </button>
                <a href="../index.php" class="btn-secondary" 
                   style="margin-left: 10px; text-decoration: none; display: inline-block;">
                    Batal
                </a>
            </div>
            
        </form>
    </div>

    <script src="<?php echo $base_url; ?>/admin/asset/js/script_admin.js"></script>
</body>
</html>