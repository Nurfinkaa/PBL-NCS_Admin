<?php 
// File: admin/include/edit_footer.php
session_start();

$page_title = "Edit Footer Details";
$current_page = "edit_footer";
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
        <a href="edit_header.php">Edit Header Title</a>
        <a href="edit_footer.php" class="active">Edit Footer Details</a>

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
            Footer berhasil diperbarui!
        </div>
        <?php endif; ?>
        
        <form id="formFooter" method="POST">
            
            <fieldset>
                <legend>Informasi Kontak</legend>
                
                <div class="form-group">
                    <label for="alamat">Alamat Lengkap <span style="color: red;">*</span></label>
                    <textarea id="alamat" name="alamat" rows="3" required>Jl. Soekarno Hatta No. 9, Malang, Jawa Timur 65141</textarea>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" 
                           value="ncslab@polinema.ac.id">
                </div>
                
                <div class="form-group">
                    <label for="telepon">Telepon</label>
                    <input type="text" id="telepon" name="telepon" 
                           value="(0341) 404424">
                </div>
                
                <div class="form-group">
                    <label for="fax">Fax (Opsional)</label>
                    <input type="text" id="fax" name="fax" 
                           value="(0341) 404420">
                </div>
            </fieldset>
            
            <fieldset>
                <legend>Media Sosial</legend>
                
                <div class="form-group">
                    <label for="facebook">Facebook URL</label>
                    <input type="url" id="facebook" name="facebook" 
                           placeholder="https://facebook.com/...">
                </div>
                
                <div class="form-group">
                    <label for="instagram">Instagram URL</label>
                    <input type="url" id="instagram" name="instagram" 
                           placeholder="https://instagram.com/...">
                </div>
                
                <div class="form-group">
                    <label for="twitter">Twitter/X URL</label>
                    <input type="url" id="twitter" name="twitter" 
                           placeholder="https://twitter.com/...">
                </div>
                
                <div class="form-group">
                    <label for="youtube">YouTube URL</label>
                    <input type="url" id="youtube" name="youtube" 
                           placeholder="https://youtube.com/...">
                </div>
                
                <div class="form-group">
                    <label for="linkedin">LinkedIn URL</label>
                    <input type="url" id="linkedin" name="linkedin" 
                           placeholder="https://linkedin.com/...">
                </div>
            </fieldset>
            
            <fieldset>
                <legend>Copyright & Info Tambahan</legend>
                
                <div class="form-group">
                    <label for="copyright_text">Teks Copyright</label>
                    <input type="text" id="copyright_text" name="copyright_text" 
                           value="© 2024 NCS Lab - Politeknik Negeri Malang. All Rights Reserved.">
                </div>
                
                <div class="form-group">
                    <label for="footer_description">Deskripsi Footer</label>
                    <textarea id="footer_description" name="footer_description" rows="4">Network and Cyber Security Laboratory adalah pusat penelitian dan pengembangan di bidang keamanan jaringan dan siber di Politeknik Negeri Malang.</textarea>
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