<?php 
// File: admin/beranda/edit_beranda.php
session_start();

$page_title = "Edit Beranda & Deskripsi";
$current_page = "edit_beranda";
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
        
        <a href="edit_beranda.php" class="active">Edit Beranda & Deskripsi</a>
        <a href="edit_banner.php">Edit Banner Utama</a>
        
        <div class="menu-header">PENGATURAN TAMPILAN</div>
        <a href="../profil/edit_logo.php">Edit Logo Polinema & JTI</a>
        <a href="../pengaturan/edit_header.php">Edit Header Title</a>
        <a href="../pengaturan/edit_footer.php">Edit Footer Details</a>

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
            Beranda berhasil diperbarui!
        </div>
        <?php endif; ?>
        
        <form id="formBeranda" method="POST" enctype="multipart/form-data">
            
            <fieldset>
                <legend>Konten Beranda</legend>
                
                <div class="form-group">
                    <label for="judul_beranda">Judul Beranda</label>
                    <input type="text" id="judul_beranda" name="judul_beranda" 
                           value="Selamat Datang di Network & Cyber Security Lab" required>
                </div>
                
                <div class="form-group">
                    <label for="deskripsi_beranda">Deskripsi Beranda</label>
                    <textarea id="deskripsi_beranda" name="deskripsi_beranda" rows="6" required>Network and Cyber Security Laboratory adalah laboratorium yang berfokus pada penelitian dan pengembangan di bidang keamanan jaringan dan cyber security. Kami berkomitmen untuk menghasilkan solusi inovatif dalam menghadapi tantangan keamanan digital.</textarea>
                </div>
                
                <div class="form-group">
                    <label for="gambar_beranda">Gambar Beranda (PNG/JPG, Max 5MB)</label>
                    <input type="file" id="gambar_beranda" name="gambar_beranda" 
                           accept="image/*"
                           onchange="previewImage(this, 'preview_beranda')">
                    <small style="color: #666; display: block; margin-top: 5px;">
                        *Kosongkan jika tidak ingin mengganti gambar
                    </small>
                </div>
                
                <div class="form-group">
                    <label>Preview Gambar Saat Ini</label>
                    <img id="preview_beranda" 
                         src="<?php echo $base_url; ?>asset/img/beranda_default.jpg" 
                         alt="Gambar Beranda" 
                         style="max-width: 100%; max-height: 400px; display: block; margin-top: 10px; border: 1px solid #ddd; padding: 10px; background: white;">
                </div>
            </fieldset>
            
            <fieldset>
                <legend>Sambutan Kepala Lab</legend>
                
                <div class="form-group">
                    <label for="nama_kalab">Nama Kepala Lab</label>
                    <input type="text" id="nama_kalab" name="nama_kalab" 
                           value="Dr. Nama Dosen, M.Kom" required>
                </div>
                
                <div class="form-group">
                    <label for="sambutan_kalab">Sambutan</label>
                    <textarea id="sambutan_kalab" name="sambutan_kalab" rows="8" required>Selamat datang di Network and Cyber Security Laboratory. Kami berkomitmen untuk mengembangkan riset dan inovasi di bidang keamanan siber...</textarea>
                </div>
                
                <div class="form-group">
                    <label for="foto_kalab">Foto Kepala Lab (PNG/JPG, Max 2MB)</label>
                    <input type="file" id="foto_kalab" name="foto_kalab" 
                           accept="image/*"
                           onchange="previewImage(this, 'preview_kalab')">
                </div>
                
                <div class="form-group">
                    <label>Preview Foto Saat Ini</label>
                    <img id="preview_kalab" 
                         src="<?php echo $base_url; ?>asset/img/kalab_default.jpg" 
                         alt="Foto Kepala Lab" 
                         style="max-width: 300px; display: block; margin-top: 10px; border: 1px solid #ddd; padding: 10px; background: white;">
                </div>
            </fieldset>
            
            <div class="form-group" style="padding: 0 20px;">
                <button type="submit" class="btn-primary" name="submit">
                    Simpan Perubahan
                </button>
                <a href="../index.php" class="btn-secondary" style="margin-left: 10px; text-decoration: none; display: inline-block;">
                    Batal
                </a>
            </div>
            
        </form>
    </div>

    <script src="<?php echo $base_url; ?>/admin/asset/js/script_admin.js"></script>
</body>
</html>