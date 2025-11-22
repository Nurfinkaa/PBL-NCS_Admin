<?php 
// File: admin/galeri/edit_galeri.php
session_start();

$page_title = "Kelola Galeri Foto/Video";
$current_page = "edit_galeri";
$base_url = '../';

// Dummy data untuk contoh (nanti akan diambil dari database)
$data_galeri = [
    [
        'id_galeri' => 1,
        'judul' => 'Workshop Cyber Security 2024',
        'deskripsi' => 'Kegiatan workshop tentang keamanan siber',
        'tanggal_kegiatan' => '2024-01-15',
        'media_path' => 'uploads/galeri/workshop1.jpg'
    ],
    [
        'id_galeri' => 2,
        'judul' => 'Seminar Network Security',
        'deskripsi' => 'Seminar nasional keamanan jaringan',
        'tanggal_kegiatan' => '2024-02-20',
        'media_path' => 'uploads/galeri/seminar1.jpg'
    ]
];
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
                <a href="tambah_galeri.php">Tambah Galeri</a>
                <a href="edit_galeri.php" class="active">Kelola Galeri</a>
                <div class="menu-subheader">AGENDA</div>
                <a href="tambah_agenda.php">Tambah Agenda</a>
                <a href="edit_agenda.php">Kelola Agenda</a>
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
            <?php 
            if($_GET['success'] == 'delete') {
                echo 'Galeri berhasil dihapus!';
            } else {
                echo 'Data berhasil diperbarui!';
            }
            ?>
        </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['error'])): ?>
        <div class="alert-danger">
            Terjadi kesalahan saat memproses data!
        </div>
        <?php endif; ?>
        
        <div style="background: white; padding: 20px; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Cari galeri..." 
                           onkeyup="searchTable('searchInput', 'galeriTable')"
                           style="max-width: 300px;">
                </div>
                <a href="tambah_galeri.php" class="btn-primary">
                    + Tambah Galeri Baru
                </a>
            </div>
            
            <?php if(empty($data_galeri)): ?>
                <div class="alert-info">
                    Belum ada data galeri. Silakan tambah data baru.
                </div>
            <?php else: ?>
            
            <table id="galeriTable">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Thumbnail</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Tanggal Kegiatan</th>
                        <th style="width: 200px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach($data_galeri as $galeri): 
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td>
                            <img src="<?php echo $base_url . $galeri['media_path']; ?>" 
                                 alt="<?php echo $galeri['judul']; ?>"
                                 style="width: 80px; height: 60px; object-fit: cover; border-radius: 4px;">
                        </td>
                        <td><?php echo $galeri['judul']; ?></td>
                        <td><?php echo substr($galeri['deskripsi'], 0, 50) . '...'; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($galeri['tanggal_kegiatan'])); ?></td>
                        <td style="text-align: center;">
                            <a href="edit_galeri_form.php?id=<?php echo $galeri['id_galeri']; ?>" 
                               class="btn-warning" style="margin-right: 5px;">
                                Edit
                            </a>
                            <button onclick="return confirmDelete('<?php echo $galeri['judul']; ?>')" 
                                    class="btn-danger">
                                Hapus
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <?php endif; ?>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h3>Informasi</h3>
            </div>
            <ul style="line-height: 1.8; color: #555; padding-left: 20px;">
                <li>Klik tombol "Edit" untuk mengubah data galeri</li>
                <li>Klik tombol "Hapus" untuk menghapus data galeri</li>
                <li>Gunakan kolom pencarian untuk mencari galeri tertentu</li>
                <li>Foto/video akan ditampilkan di halaman galeri website</li>
            </ul>
        </div>
    </div>

    <script src="<?php echo $base_url; ?>/admin/asset/js/script_admin.js"></script>
</body>
</html>