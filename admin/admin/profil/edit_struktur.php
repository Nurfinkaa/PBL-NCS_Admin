<?php 
// File: admin/profil/edit_struktur.php
session_start();

$page_title = "Struktur Organisasi";
$current_page = "edit_struktur";
$base_url = '../';

// Dummy data (nanti diambil dari database: dosen + anggota_lab)
$struktur = [
    [
        'id_anggota' => 1,
        'nama_dosen' => 'Dr. Ahmad Fauzi, M.Kom',
        'jabatan' => 'Kepala Laboratorium',
        'foto' => 'asset/img/dosen1.jpg'
    ],
    [
        'id_anggota' => 2,
        'nama_dosen' => 'Siti Nurhaliza, M.T',
        'jabatan' => 'Sekretaris Lab',
        'foto' => 'asset/img/dosen2.jpg'
    ],
    [
        'id_anggota' => 3,
        'nama_dosen' => 'Budi Santoso, M.Kom',
        'jabatan' => 'Koordinator Penelitian',
        'foto' => 'asset/img/dosen3.jpg'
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
                <a href="edit_visi_misi.php">Visi & Misi</a>
                <a href="edit_struktur.php" class="active">Struktur Organisasi</a>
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
            <?php 
            if($_GET['success'] == 'delete') {
                echo 'Anggota berhasil dihapus!';
            } else {
                echo 'Data berhasil diperbarui!';
            }
            ?>
        </div>
        <?php endif; ?>
        
        <div style="background: white; padding: 20px; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 20px;">
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="margin: 0; color: #060771;">Daftar Anggota Laboratorium</h3>
                <a href="tambah_struktur.php" class="btn-primary">
                    + Tambah Anggota
                </a>
            </div>
            
            <?php if(empty($struktur)): ?>
                <div class="alert-info">
                    Belum ada data struktur organisasi. Silakan tambah data baru.
                </div>
            <?php else: ?>
            
            <table>
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th style="width: 100px;">Foto</th>
                        <th>Nama</th>
                        <th style="width: 200px;">Jabatan</th>
                        <th style="width: 150px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach($struktur as $anggota): 
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td>
                            <img src="<?php echo $base_url . $anggota['foto']; ?>" 
                                 alt="<?php echo $anggota['nama_dosen']; ?>"
                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 50%; border: 2px solid #060771;">
                        </td>
                        <td><strong><?php echo $anggota['nama_dosen']; ?></strong></td>
                        <td>
                            <span class="badge badge-info">
                                <?php echo $anggota['jabatan']; ?>
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <a href="edit_struktur_form.php?id=<?php echo $anggota['id_anggota']; ?>" 
                               class="btn-warning" style="margin-right: 5px;">
                                Edit
                            </a>
                            <button onclick="return confirmDelete('<?php echo $anggota['nama_dosen']; ?>')" 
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
                <h3>Informasi Jabatan</h3>
            </div>
            <ul style="line-height: 1.8; color: #555; padding-left: 20px;">
                <li><strong>Kepala Laboratorium</strong> - Memimpin dan mengkoordinasikan seluruh kegiatan lab</li>
                <li><strong>Sekretaris Lab</strong> - Mengelola administrasi dan dokumentasi</li>
                <li><strong>Koordinator Penelitian</strong> - Mengkoordinasikan kegiatan penelitian</li>
                <li><strong>Koordinator Pengabdian</strong> - Mengkoordinasikan kegiatan pengabdian masyarakat</li>
                <li><strong>Anggota</strong> - Dosen yang tergabung dalam laboratorium</li>
            </ul>
        </div>
    </div>

    <script src="<?php echo $base_url; ?>/admin/asset/js/script_admin.js"></script>
</body>
</html>