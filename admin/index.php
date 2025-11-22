<?php 
// File: admin/index.php
session_start();

// Cek apakah admin sudah login. Jika belum, redirect ke login.php
// if (!isset($_SESSION['user_id'])) {
//     header("Location: login.php");
//     exit();
// }

$page_title = "Dashboard Admin";
$current_page = "dashboard";
$base_url = './'; 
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
        
        <a href="index.php" class="<?php echo $current_page == 'dashboard' ? 'active' : ''; ?>">Dashboard</a>
        
        <a href="beranda/edit_beranda.php">Edit Beranda & Deskripsi</a>
        <a href="beranda/edit_banner.php">Edit Banner Utama</a>
        
        <div class="menu-header">PENGATURAN TAMPILAN</div>
        <a href="profil/edit_logo.php">Edit Logo Polinema & JTI</a> 
        <a href="pengaturan/edit_header.php">Edit Header Title</a> 
        <a href="pengaturan/edit_footer.php">Edit Footer Details</a>  

        <div class="menu-header">MANAJEMEN KONTEN</div>
        
        <div class="dropdown-item">
            <a href="javascript:void(0);" class="dropdown-toggle" onclick="toggleMenu('manajemenKonten')">
                PROFIL
                <span class="dropdown-icon" id="icon-manajemenKonten">></span>
            </a>
            <div class="submenu-wrapper" id="manajemenKonten">
                <a href="profil/edit_visi_misi.php">Visi & Misi</a>
                <a href="profil/edit_struktur.php">Struktur Organisasi</a>
            </div>
        </div>
        
        <div class="dropdown-item">
            <a href="javascript:void(0);" class="dropdown-toggle" onclick="toggleMenu('galeriMenu')">
                GALERI
                <span class="dropdown-icon" id="icon-galeriMenu">></span>
            </a>
            <div class="submenu-wrapper" id="galeriMenu">
                <div class="menu-subheader">GALERI FOTO/VIDEO</div>
                <a href="galeri/tambah_galeri.php">Tambah Galeri</a>
                <a href="galeri/edit_galeri.php">Kelola Galeri</a> 
                <div class="menu-subheader">AGENDA</div>
                <a href="galeri/tambah_agenda.php">Tambah Agenda</a>
                <a href="galeri/edit_agenda.php">Kelola Agenda</a> 
            </div>
        </div>
        
        <div class="dropdown-item">
            <a href="javascript:void(0);" class="dropdown-toggle" onclick="toggleMenu('arsipMenu')">
                ARSIP
                <span class="dropdown-icon" id="icon-arsipMenu">></span>
            </a>
            <div class="submenu-wrapper" id="arsipMenu">
                <div class="menu-subheader">PENELITIAN</div>
                <a href="arsip/tambah_penelitian.php">Tambah Penelitian</a>
                <a href="arsip/edit_penelitian.php">Kelola Penelitian</a> 
                <div class="menu-subheader">PENGABDIAN</div>
                <a href="arsip/tambah_pengabdian.php">Tambah Pengabdian</a>
                <a href="arsip/edit_pengabdian.php">Kelola Pengabdian</a> 
            </div>
        </div>

        <div class="dropdown-item">
            <a href="javascript:void(0);" class="dropdown-toggle" onclick="toggleMenu('layananMenu')">
                LAYANAN
                <span class="dropdown-icon" id="icon-layananMenu">></span>
            </a>
            <div class="submenu-wrapper" id="layananMenu">
                <a href="layanan/edit_sarana_prasarana.php">Sarana & Prasarana</a>
                <a href="layanan/lihat_pesan.php">Pesan Konsultatif</a>
            </div>
        </div>
        
        <a href="logout.php" style="margin-top: 20px;">Logout</a>
    </div>

    <div class="content">
        <div class="admin-header">
            <h1>Selamat Datang di <?php echo $page_title; ?></h1>
        </div>
        
        <p>Gunakan menu sidebar untuk mengelola konten sesuai struktur folder. Untuk mulai bekerja, silakan klik salah satu menu di samping.</p>
        
        <!-- Dashboard Statistics (Optional) -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 30px;">
            
            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); border-left: 4px solid #060771;">
                <h3 style="margin: 0 0 10px 0; color: #060771;">Total Galeri</h3>
                <p style="font-size: 2em; font-weight: bold; margin: 0; color: #FCD917;">0</p>
                <small style="color: #666;">Foto & Video</small>
            </div>
            
            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); border-left: 4px solid #060771;">
                <h3 style="margin: 0 0 10px 0; color: #060771;">Total Agenda</h3>
                <p style="font-size: 2em; font-weight: bold; margin: 0; color: #FCD917;">0</p>
                <small style="color: #666;">Kegiatan Mendatang</small>
            </div>
            
            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); border-left: 4px solid #060771;">
                <h3 style="margin: 0 0 10px 0; color: #060771;">Total Penelitian</h3>
                <p style="font-size: 2em; font-weight: bold; margin: 0; color: #FCD917;">0</p>
                <small style="color: #666;">Dokumen Penelitian</small>
            </div>
            
            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); border-left: 4px solid #060771;">
                <h3 style="margin: 0 0 10px 0; color: #060771;">Pesan Masuk</h3>
                <p style="font-size: 2em; font-weight: bold; margin: 0; color: #FCD917;">0</p>
                <small style="color: #666;">Pesan Konsultatif</small>
            </div>
            
        </div>
    </div>

    <script src="<?php echo $base_url; ?>asset/js/script_admin.js"></script>
</body>
</html>