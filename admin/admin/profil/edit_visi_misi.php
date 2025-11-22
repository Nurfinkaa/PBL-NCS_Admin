<?php 
// File: admin/profil/edit_visi_misi.php
session_start();

$page_title = "Edit Visi & Misi";
$current_page = "edit_visi_misi";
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
        <a href="edit_logo.php">Edit Logo Polinema & JTI</a>
        <a href="../include/edit_header.php">Edit Header Title</a>
        <a href="../include/edit_footer.php">Edit Footer Details</a>

        <div class="menu-header">MANAJEMEN KONTEN</div>
        
        <div class="dropdown-item">
            <a href="javascript:void(0);" class="dropdown-toggle" onclick="toggleMenu('manajemenKonten')">
                PROFIL
                <span class="dropdown-icon" id="icon-manajemenKonten">></span>
            </a>
            <div class="submenu-wrapper" id="manajemenKonten">
                <a href="edit_visi_misi.php" class="active">Visi & Misi</a>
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
            Visi dan Misi berhasil diperbarui!
        </div>
        <?php endif; ?>
        
        <form id="formVisiMisi" method="POST">
            
            <fieldset>
                <legend>Visi Laboratorium</legend>
                
                <div class="form-group">
                    <label for="visi">Visi <span style="color: red;">*</span></label>
                    <textarea id="visi" name="visi" rows="6" required>Menjadi laboratorium rujukan di bidang Network and Cyber Security yang menghasilkan penelitian dan inovasi berkualitas tinggi untuk mendukung transformasi digital Indonesia.</textarea>
                </div>
            </fieldset>
            
            <fieldset>
                <legend>Misi Laboratorium</legend>
                
                <div class="form-group">
                    <label>Misi 1 <span style="color: red;">*</span></label>
                    <textarea name="misi[]" rows="3" required>Melaksanakan penelitian dan pengembangan di bidang keamanan jaringan dan cyber security.</textarea>
                </div>
                
                <div class="form-group">
                    <label>Misi 2 <span style="color: red;">*</span></label>
                    <textarea name="misi[]" rows="3" required>Memberikan layanan konsultasi dan pelatihan keamanan siber kepada industri dan masyarakat.</textarea>
                </div>
                
                <div class="form-group">
                    <label>Misi 3 <span style="color: red;">*</span></label>
                    <textarea name="misi[]" rows="3" required>Membangun ekosistem riset yang kolaboratif dengan institusi nasional dan internasional.</textarea>
                </div>
                
                <div class="form-group">
                    <label>Misi 4 (Opsional)</label>
                    <textarea name="misi[]" rows="3">Menghasilkan publikasi ilmiah berkualitas tinggi di tingkat nasional dan internasional.</textarea>
                </div>
                
                <div class="form-group">
                    <label>Misi 5 (Opsional)</label>
                    <textarea name="misi[]" rows="3">Mengembangkan SDM yang kompeten dan profesional di bidang cyber security.</textarea>
                </div>
            </fieldset>
            
            <fieldset>
                <legend>Tujuan Laboratorium</legend>
                
                <div class="form-group">
                    <label for="tujuan">Tujuan</label>
                    <textarea id="tujuan" name="tujuan" rows="8">1. Meningkatkan kapasitas riset di bidang network and cyber security
2. Mengembangkan solusi keamanan yang inovatif dan aplikatif
3. Membangun kemitraan dengan industri dan pemerintah
4. Meningkatkan kesadaran masyarakat tentang keamanan siber
5. Mencetak lulusan yang kompeten di bidang cyber security</textarea>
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
        
        <div class="card" style="margin-top: 30px;">
            <div class="card-header">
                <h3>Panduan Pengisian</h3>
            </div>
            <ul style="line-height: 1.8; color: #555; padding-left: 20px;">
                <li>Visi harus menggambarkan tujuan jangka panjang laboratorium</li>
                <li>Misi adalah langkah-langkah strategis untuk mencapai visi</li>
                <li>Minimal isi 3 misi, maksimal 5 misi</li>
                <li>Tujuan bisa diisi dalam bentuk poin-poin atau paragraf</li>
                <li>Gunakan bahasa yang jelas dan mudah dipahami</li>
            </ul>
        </div>
    </div>

    <script src="<?php echo $base_url; ?>/admin/asset/js/script_admin.js"></script>
</body>
</html>