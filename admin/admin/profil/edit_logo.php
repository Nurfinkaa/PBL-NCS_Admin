<?php 
// File: admin/profil/edit_logo.php
session_start();

$page_title = "Edit Logo Polinema & JTI";
$current_page = "edit_logo";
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
        
        <a href="../beranda/edit_beranda.php">Edit Beranda & Deskripsi</a>
        <a href="../beranda/edit_banner.php">Edit Banner Utama</a>
        
        <div class="menu-header">PENGATURAN TAMPILAN</div>
        <a href="edit_logo.php" class="active">Edit Logo Polinema & JTI</a>
        <a href="../pengaturan/edit_header.php">Edit Header Title</a>
        <a href="../pengaturan/edit_footer.php">Edit Footer Details</a>

        <div class="menu-header">MANAJEMEN KONTEN</div>
        
        <div class="dropdown-item">
            <a href="javascript:void(0);" class="dropdown-toggle" onclick="toggleMenu('manajemenKonten')">
                PROFIL
                <span class="dropdown-icon" id="icon-manajemenKonten">></span>
            </a>
            <div class="submenu-wrapper" id="manajemenKonten">
                <a href="edit_visi_misi.php">Visi & Misi</a>
                <a href="edit_struktur.php">Struktur Organisasi</a>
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
            Logo berhasil diperbarui!
        </div>
        <?php endif; ?>
        
        <form id="formLogo" method="POST" enctype="multipart/form-data" action="">
            
            <fieldset>
                <legend>Logo Polinema</legend>
                
                <div class="form-group">
                    <label for="nama_logo_polinema">Nama Logo</label>
                    <input type="text" id="nama_logo_polinema" name="nama_logo_polinema" 
                           value="Logo Polinema" required>
                </div>
                
                <div class="form-group">
                    <label for="file_logo_polinema">Upload Logo Baru (PNG/JPG, Max 2MB)</label>
                    <input type="file" id="file_logo_polinema" name="file_logo_polinema" 
                           accept="image/png, image/jpeg, image/jpg"
                           onchange="previewImage(this, 'preview_polinema')">
                    <small style="color: #666; display: block; margin-top: 5px;">
                        *Kosongkan jika tidak ingin mengganti logo
                    </small>
                </div>
                
                <div class="form-group">
                    <label>Preview Logo Saat Ini</label>
                    <img id="preview_polinema" 
                         src="<?php echo $base_url; ?>asset/img/logo_polinema.png" 
                         alt="Logo Polinema" 
                         style="max-width: 200px; display: block; margin-top: 10px; border: 1px solid #ddd; padding: 10px; background: white;">
                </div>
            </fieldset>
            
            <fieldset>
                <legend>Logo Jurusan Teknologi Informasi (JTI)</legend>
                
                <div class="form-group">
                    <label for="nama_logo_jti">Nama Logo</label>
                    <input type="text" id="nama_logo_jti" name="nama_logo_jti" 
                           value="Logo JTI" required>
                </div>
                
                <div class="form-group">
                    <label for="file_logo_jti">Upload Logo Baru (PNG/JPG, Max 2MB)</label>
                    <input type="file" id="file_logo_jti" name="file_logo_jti" 
                           accept="image/png, image/jpeg, image/jpg"
                           onchange="previewImage(this, 'preview_jti')">
                    <small style="color: #666; display: block; margin-top: 5px;">
                        *Kosongkan jika tidak ingin mengganti logo
                    </small>
                </div>
                
                <div class="form-group">
                    <label>Preview Logo Saat Ini</label>
                    <img id="preview_jti" 
                         src="<?php echo $base_url; ?>asset/img/logo_jti.png" 
                         alt="Logo JTI" 
                         style="max-width: 200px; display: block; margin-top: 10px; border: 1px solid #ddd; padding: 10px; background: white;">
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
        
        <div class="card" style="margin-top: 30px;">
            <div class="card-header">
                <h3>Panduan Upload Logo</h3>
            </div>
            <ul style="line-height: 1.8; color: #555; padding-left: 20px;">
                <li>Format file yang diperbolehkan: PNG, JPG, atau JPEG</li>
                <li>Ukuran maksimal file: 2MB</li>
                <li>Resolusi yang disarankan: 500x500 pixels (rasio 1:1)</li>
                <li>Logo akan ditampilkan di header website</li>
                <li>Gunakan logo dengan background transparan untuk hasil terbaik</li>
            </ul>
        </div>
    </div>

    <script src="<?php echo $base_url; ?>/admin/asset/js/script_admin.js"></script>
</body>
</html>